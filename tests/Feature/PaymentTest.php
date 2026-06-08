<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.sslcommerz.enabled' => true,
            'services.sslcommerz.sandbox' => true,
            'services.sslcommerz.store_id' => 'test-store',
            'services.sslcommerz.store_password' => 'test-password',
            'services.sslcommerz.currency' => 'USD',
        ]);
    }

    public function test_online_checkout_creates_payment_attempt_and_redirects_to_gateway(): void
    {
        Http::fake([
            '*gwprocess*' => Http::response([
                'status' => 'SUCCESS',
                'GatewayPageURL' => 'https://sandbox.sslcommerz.com/pay',
                'sessionkey' => 'session-key',
            ]),
        ]);

        $customer = User::factory()->create();
        $product = $this->product();

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), $this->checkoutData())
            ->assertRedirect('https://sandbox.sslcommerz.com/pay');

        $order = Order::query()->firstOrFail();
        $transaction = PaymentTransaction::query()->firstOrFail();

        $this->assertSame('sslcommerz', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('initiated', $transaction->status);
        $this->assertSame('session-key', $transaction->session_key);
        $this->assertSame($order->id, $transaction->order_id);
    }

    public function test_valid_gateway_callback_marks_payment_paid_once(): void
    {
        $customer = User::factory()->create();
        $order = $this->onlineOrder($customer);
        $transaction = $this->transaction($order);

        Http::fake([
            '*validationserverAPI*' => Http::response($this->validGatewayResponse($transaction)),
        ]);

        $payload = ['tran_id' => $transaction->transaction_id, 'val_id' => 'validation-123'];

        $this->actingAs($customer)
            ->post(route('payments.sslcommerz.success'), $payload)
            ->assertRedirect(route('payments.result', $order));

        $this->assertSame('paid', $transaction->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('processing', $order->fresh()->status);

        $this->post(route('payments.sslcommerz.ipn'), $payload)
            ->assertOk()
            ->assertJson(['message' => 'Already processed.']);

        $this->assertSame(1, PaymentTransaction::query()->where('status', 'paid')->count());
    }

    public function test_mismatched_gateway_validation_does_not_mark_order_paid(): void
    {
        $customer = User::factory()->create();
        $order = $this->onlineOrder($customer);
        $transaction = $this->transaction($order);

        Http::fake([
            '*validationserverAPI*' => Http::response([
                ...$this->validGatewayResponse($transaction),
                'amount' => '1.00',
            ]),
        ]);

        $this->actingAs($customer)
            ->post(route('payments.sslcommerz.success'), [
                'tran_id' => $transaction->transaction_id,
                'val_id' => 'validation-123',
            ])
            ->assertRedirect(route('payments.result', $order));

        $this->assertSame('initiated', $transaction->fresh()->status);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_failed_callback_marks_attempt_and_order_payment_failed(): void
    {
        $customer = User::factory()->create();
        $order = $this->onlineOrder($customer);
        $transaction = $this->transaction($order);

        $this->actingAs($customer)
            ->post(route('payments.sslcommerz.fail'), [
                'tran_id' => $transaction->transaction_id,
            ])
            ->assertRedirect(route('payments.result', $order));

        $this->assertSame('failed', $transaction->fresh()->status);
        $this->assertSame('failed', $order->fresh()->payment_status);
    }

    public function test_customer_is_redirected_from_another_customers_payment_result(): void
    {
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $order = $this->onlineOrder($owner);

        $this->actingAs($otherCustomer)
            ->get(route('payments.result', $order))
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('error', 'This payment is not available for your account.');
    }

    public function test_admin_cannot_manually_mark_online_payment_paid(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $order = $this->onlineOrder($customer);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => 'processing',
                'payment_status' => 'paid',
            ])
            ->assertSessionHasErrors('payment_status');

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    private function onlineOrder(User $customer): Order
    {
        return Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'ZYV-PAY-'.fake()->unique()->numerify('######'),
            'customer_name' => $customer->name,
            'email' => $customer->email,
            'phone' => '01700000000',
            'address' => 'Test Address',
            'city' => 'Dhaka',
            'subtotal' => 120,
            'shipping_amount' => 0,
            'total' => 120,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'pending',
            'status' => 'pending',
            'placed_at' => now(),
        ]);
    }

    private function transaction(Order $order): PaymentTransaction
    {
        return $order->paymentTransactions()->create([
            'gateway' => 'sslcommerz',
            'transaction_id' => 'ZYVPAY-TEST-'.fake()->unique()->numerify('######'),
            'amount' => $order->total,
            'currency' => 'USD',
            'status' => 'initiated',
        ]);
    }

    private function validGatewayResponse(PaymentTransaction $transaction): array
    {
        return [
            'status' => 'VALID',
            'tran_id' => $transaction->transaction_id,
            'amount' => (string) $transaction->amount,
            'currency' => $transaction->currency,
            'bank_tran_id' => 'BANK-123',
            'card_type' => 'VISA',
            'card_brand' => 'VISA',
        ];
    }

    private function product(): Product
    {
        return Product::query()->create([
            'category_name' => 'Fashion',
            'name' => 'Online Payment Product',
            'slug' => 'online-payment-product',
            'short_description' => 'Test product',
            'description' => 'Test product',
            'sku' => 'PAY-001',
            'stock_quantity' => 10,
            'brand' => 'Zyvora',
            'featured' => false,
            'price' => 120,
            'old_price' => 140,
            'rating' => 4.5,
            'is_trending' => false,
            'status' => true,
            'sort_order' => 1,
        ]);
    }

    private function checkoutData(): array
    {
        return [
            'customer_name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '01700000000',
            'address' => '123 Test Road',
            'city' => 'Dhaka',
            'postal_code' => '1200',
            'notes' => 'Call before delivery.',
            'payment_method' => 'sslcommerz',
        ];
    }
}
