<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\SslCommerzService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(private readonly SslCommerzService $sslCommerz) {}

    public function result(Request $request, Order $order): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfNotOwner($request, $order)) {
            return $redirect;
        }

        return view('frontend.payments.result', [
            'order' => $order->load('latestPaymentTransaction'),
            'onlinePaymentAvailable' => $this->sslCommerz->isConfigured(),
        ]);
    }

    public function retry(Request $request, Order $order): RedirectResponse
    {
        if ($redirect = $this->redirectIfNotOwner($request, $order)) {
            return $redirect;
        }

        if ($order->payment_method !== 'sslcommerz' || $order->payment_status === 'paid' || $order->status === 'cancelled') {
            return redirect()->route('payments.result', $order)->with('error', 'This order is not eligible for another payment attempt.');
        }

        if (! $this->sslCommerz->isConfigured()) {
            return back()->with('error', 'Online payment is temporarily unavailable.');
        }

        $transaction = $order->paymentTransactions()->create([
            'gateway' => 'sslcommerz',
            'transaction_id' => 'ZYVPAY-'.Str::upper(Str::random(20)),
            'amount' => $order->total,
            'currency' => config('services.sslcommerz.currency'),
            'status' => 'initiated',
        ]);

        try {
            return redirect()->away($this->sslCommerz->initiate($order, $transaction));
        } catch (RuntimeException $exception) {
            $transaction->update([
                'status' => 'failed',
                'gateway_response' => ['message' => $exception->getMessage()],
            ]);

            return back()->with('error', 'The payment session could not start. Please try again later.');
        }
    }

    public function success(Request $request): RedirectResponse
    {
        $transaction = $this->findTransaction($request);

        if (! $transaction) {
            return redirect()->route('home')->with('error', 'The payment transaction could not be identified.');
        }

        if ($transaction->status === 'paid') {
            return redirect()->route('payments.result', $transaction->order);
        }

        $validationId = (string) $request->input('val_id');

        try {
            $validation = $this->sslCommerz->validate($validationId);
            $this->markPaidIfValid($transaction, $validation, $validationId);
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('payments.result', $transaction->order)
                ->with('error', 'Payment validation is still pending. The gateway notification will update it automatically.');
        }

        return redirect()->route('payments.result', $transaction->order);
    }

    public function fail(Request $request): RedirectResponse
    {
        $transaction = $this->findTransaction($request);
        $this->markUnpaid($transaction, 'failed', $request->all());

        return $transaction
            ? redirect()->route('payments.result', $transaction->order)->with('error', 'The online payment was not completed.')
            : redirect()->route('home')->with('error', 'The payment transaction could not be identified.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $transaction = $this->findTransaction($request);
        $this->markUnpaid($transaction, 'cancelled', $request->all());

        return $transaction
            ? redirect()->route('payments.result', $transaction->order)->with('error', 'The online payment was cancelled.')
            : redirect()->route('home')->with('error', 'The payment transaction could not be identified.');
    }

    public function ipn(Request $request): JsonResponse
    {
        $transaction = $this->findTransaction($request);

        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }

        if ($transaction->status === 'paid') {
            return response()->json(['message' => 'Already processed.']);
        }

        $validationId = (string) $request->input('val_id');

        try {
            $validation = $this->sslCommerz->validate($validationId);
            $this->markPaidIfValid($transaction, $validation, $validationId);
        } catch (RuntimeException $exception) {
            return response()->json(['message' => 'Validation unavailable.'], 503);
        }

        return response()->json(['message' => 'Payment notification processed.']);
    }

    private function markPaidIfValid(PaymentTransaction $transaction, array $validation, string $validationId): void
    {
        $validStatus = in_array(data_get($validation, 'status'), ['VALID', 'VALIDATED'], true);
        $sameTransaction = hash_equals($transaction->transaction_id, (string) data_get($validation, 'tran_id'));
        $sameCurrency = hash_equals($transaction->currency, (string) data_get($validation, 'currency'));
        $sameAmount = abs((float) $transaction->amount - (float) data_get($validation, 'amount')) < 0.01;

        if (! $validStatus || ! $sameTransaction || ! $sameCurrency || ! $sameAmount) {
            throw new RuntimeException('The payment validation response did not match the order.');
        }

        DB::transaction(function () use ($transaction, $validation, $validationId): void {
            $lockedTransaction = PaymentTransaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if ($lockedTransaction->status === 'paid') {
                return;
            }

            $lockedTransaction->update([
                'status' => 'paid',
                'validation_id' => $validationId,
                'gateway_transaction_id' => data_get($validation, 'bank_tran_id'),
                'card_type' => data_get($validation, 'card_type'),
                'card_brand' => data_get($validation, 'card_brand'),
                'gateway_response' => $validation,
                'paid_at' => now(),
            ]);

            $lockedTransaction->order()->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);
        });
    }

    private function markUnpaid(?PaymentTransaction $transaction, string $status, array $response): void
    {
        if ($transaction && $transaction->status !== 'paid') {
            $transaction->update([
                'status' => $status,
                'gateway_response' => $response,
            ]);

            $transaction->order()->where('payment_status', '!=', 'paid')->update([
                'payment_status' => 'failed',
            ]);
        }
    }

    private function findTransaction(Request $request): ?PaymentTransaction
    {
        $transactionId = (string) $request->input('tran_id');

        return PaymentTransaction::query()
            ->with('order')
            ->where('transaction_id', $transactionId)
            ->first();
    }

    private function redirectIfNotOwner(Request $request, Order $order): ?RedirectResponse
    {
        if ($order->user_id === $request->user()->id) {
            return null;
        }

        return redirect()
            ->route('orders.index')
            ->with('error', 'This payment is not available for your account.');
    }
}
