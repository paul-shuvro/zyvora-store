<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SslCommerzService
{
    public function isConfigured(): bool
    {
        return (bool) config('services.sslcommerz.enabled')
            && filled(config('services.sslcommerz.store_id'))
            && filled(config('services.sslcommerz.store_password'));
    }

    public function initiate(Order $order, PaymentTransaction $transaction): string
    {
        $this->ensureConfigured();

        $response = Http::asForm()
            ->timeout(20)
            ->retry(2, 300)
            ->post($this->baseUrl().'/gwprocess/v4/api.php', [
                'store_id' => config('services.sslcommerz.store_id'),
                'store_passwd' => config('services.sslcommerz.store_password'),
                'total_amount' => number_format((float) $transaction->amount, 2, '.', ''),
                'currency' => $transaction->currency,
                'tran_id' => $transaction->transaction_id,
                'success_url' => route('payments.sslcommerz.success'),
                'fail_url' => route('payments.sslcommerz.fail'),
                'cancel_url' => route('payments.sslcommerz.cancel'),
                'ipn_url' => route('payments.sslcommerz.ipn'),
                'cus_name' => $order->customer_name,
                'cus_email' => $order->email,
                'cus_add1' => $order->address,
                'cus_city' => $order->city,
                'cus_postcode' => $order->postal_code ?: 'N/A',
                'cus_country' => 'Bangladesh',
                'cus_phone' => $order->phone,
                'shipping_method' => 'YES',
                'ship_name' => $order->customer_name,
                'ship_add1' => $order->address,
                'ship_city' => $order->city,
                'ship_postcode' => $order->postal_code ?: 'N/A',
                'ship_country' => 'Bangladesh',
                'product_name' => 'Zyvora Order '.$order->order_number,
                'product_category' => 'Ecommerce',
                'product_profile' => 'general',
                'value_a' => (string) $order->id,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('The payment gateway could not be reached.');
        }

        $payload = $response->json();
        $gatewayUrl = data_get($payload, 'GatewayPageURL');
        $gatewayHost = parse_url((string) $gatewayUrl, PHP_URL_HOST);

        if (
            ! $gatewayUrl
            || data_get($payload, 'status') !== 'SUCCESS'
            || parse_url((string) $gatewayUrl, PHP_URL_SCHEME) !== 'https'
            || ! $gatewayHost
            || ($gatewayHost !== 'sslcommerz.com' && ! str_ends_with($gatewayHost, '.sslcommerz.com'))
        ) {
            $transaction->update(['gateway_response' => $payload]);
            throw new RuntimeException(data_get($payload, 'failedreason', 'The payment session could not be created.'));
        }

        $transaction->update([
            'session_key' => data_get($payload, 'sessionkey'),
            'gateway_response' => $payload,
        ]);

        return $gatewayUrl;
    }

    public function validate(string $validationId): array
    {
        $this->ensureConfigured();

        $response = Http::timeout(20)
            ->retry(2, 300)
            ->get($this->baseUrl().'/validator/api/validationserverAPI.php', [
                'val_id' => $validationId,
                'store_id' => config('services.sslcommerz.store_id'),
                'store_passwd' => config('services.sslcommerz.store_password'),
                'format' => 'json',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('The payment validation service could not be reached.');
        }

        return $response->json();
    }

    private function baseUrl(): string
    {
        return config('services.sslcommerz.sandbox')
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    private function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Online payment is not configured yet.');
        }
    }
}
