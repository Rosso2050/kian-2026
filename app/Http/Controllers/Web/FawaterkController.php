<?php

namespace App\Http\Controllers\Web;

use App\Entities\FawaterkPayment;
use App\Http\Controllers\Controller;
use App\Services\Fawaterk\FawaterkOrderFulfillmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FawaterkController extends Controller
{
    /** @var FawaterkOrderFulfillmentService */
    protected $fulfillment;

    public function __construct(FawaterkOrderFulfillmentService $fulfillment)
    {
        $this->fulfillment = $fulfillment;
    }

    public function success(Request $request)
    {
        $payment = $this->resolvePayment($request);
        if ($payment && $payment->isPending()) {
            try {
                $this->fulfillment->fulfill($payment, $request->all());
            } catch (\Throwable $e) {
                Log::error('Fawaterk success fulfill failed', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($payment && $payment->fresh()->isPaid()) {
            if (Auth::check()) {
                \Cart::clear();
                \Cart::session(Auth::id())->clear();
            }
            return redirect()->route('cart.list')
                ->with('flash_message', __('lang.fawaterk_payment_success'));
        }

        return redirect()->route('cart.list')
            ->with('flash_message', __('lang.fawaterk_payment_pending'));
    }

    public function fail(Request $request)
    {
        $payment = $this->resolvePayment($request);
        if ($payment && $payment->isPending()) {
            $this->fulfillment->markFailed($payment, $request->all());
        }

        return redirect()->route('cart.list')
            ->withErrors([__('lang.fawaterk_payment_failed')]);
    }

    public function pending(Request $request)
    {
        return redirect()->route('cart.list')
            ->with('flash_message', __('lang.fawaterk_payment_pending'));
    }

    /**
     * Webhook endpoint — configure in Fawaterk dashboard (prefer URL ending with _json).
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        Log::info('Fawaterk webhook received', $payload);

        $payment = $this->resolvePayment($request);
        if (!$payment) {
            return response()->json(['status' => 'ignored', 'reason' => 'payment_not_found'], 404);
        }

        $status = strtolower((string) (
            $payload['invoice_status']
            ?? $payload['status']
            ?? $payload['invoiceStatus']
            ?? ''
        ));

        try {
            if (in_array($status, ['paid', 'success', 'successful'], true)) {
                $this->fulfillment->fulfill($payment, $payload);
            } elseif (in_array($status, ['failed', 'fail', 'cancelled', 'canceled', 'expired'], true)) {
                if ($status === 'expired') {
                    $payment->status = 'expired';
                    $payment->webhook_payload = $payload;
                    $payment->save();
                } else {
                    $this->fulfillment->markFailed($payment, $payload);
                }
            } else {
                $payment->webhook_payload = $payload;
                $payment->invoice_id = $payload['invoice_id'] ?? $payment->invoice_id;
                $payment->invoice_key = $payload['invoice_key'] ?? ($payload['invoiceKey'] ?? $payment->invoice_key);
                $payment->save();
            }
        } catch (\Throwable $e) {
            Log::error('Fawaterk webhook processing failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * @param Request $request
     * @return FawaterkPayment|null
     */
    protected function resolvePayment(Request $request)
    {
        $id = $request->get('payment_id')
            ?? $request->get('local_payment_id')
            ?? data_get($request->all(), 'pay_load.payment_id');

        if (!$id && $request->filled('pay_load')) {
            $payload = $request->get('pay_load');
            if (is_string($payload)) {
                $decoded = json_decode($payload, true);
                $id = $decoded['payment_id'] ?? null;
            } elseif (is_array($payload)) {
                $id = $payload['payment_id'] ?? null;
            }
        }

        if ($id) {
            return FawaterkPayment::find((int) $id);
        }

        if ($request->filled('intent_key')) {
            return FawaterkPayment::where('intent_key', $request->get('intent_key'))->first();
        }

        if ($request->filled('invoice_id')) {
            return FawaterkPayment::where('invoice_id', (string) $request->get('invoice_id'))->first();
        }

        if ($request->filled('invoice_key')) {
            return FawaterkPayment::where('invoice_key', (string) $request->get('invoice_key'))->first();
        }

        return null;
    }
}
