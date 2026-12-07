<?php

namespace App\Services\Fawaterk;

use App\Entities\Course;
use App\Entities\FawaterkPayment;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\User;
use App\Entities\UserCourse;
use App\Entities\UserRecordedCourse;
use App\Events\OrderCreated;
use App\Repositories\OrderRepository;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FawaterkOrderFulfillmentService
{
    /** @var OrderRepository */
    protected $order;

    /** @var TransactionRepository */
    protected $transaction;

    public function __construct(OrderRepository $order, TransactionRepository $transaction)
    {
        $this->order = $order;
        $this->transaction = $transaction;
    }

    /**
     * Mark payment paid and create shop order (idempotent).
     *
     * @param FawaterkPayment $payment
     * @param array $webhookData
     * @return FawaterkPayment
     */
    public function fulfill(FawaterkPayment $payment, array $webhookData = []): FawaterkPayment
    {
        return DB::transaction(function () use ($payment, $webhookData) {
            /** @var FawaterkPayment $locked */
            $locked = FawaterkPayment::where('id', $payment->id)->lockForUpdate()->first();
            if (!$locked) {
                throw new RuntimeException('Fawaterk payment not found.');
            }

            if ($locked->isPaid() && $locked->order_id) {
                if (!empty($webhookData)) {
                    $locked->webhook_payload = $webhookData;
                    $locked->save();
                }
                return $locked->fresh(['user', 'order']);
            }

            $user = User::find($locked->user_id);
            if (!$user) {
                throw new RuntimeException('Payment user not found.');
            }

            $snapshot = $locked->cart_snapshot ?: [];
            $orderItems = $this->buildOrderItems($snapshot);
            if ($orderItems->isEmpty()) {
                throw new RuntimeException('Empty cart snapshot for Fawaterk payment.');
            }

            $shipping = $snapshot['shipping'] ?? [];
            $cost = (float) ($snapshot['cost'] ?? $locked->amount);
            $bv = (float) ($snapshot['bv'] ?? 0);

            // Credit EC from gateway, then debit as purchase so BV/listeners run normally.
            $this->transaction->addTransaction(
                0,
                $user->id,
                $cost,
                0,
                $user->getTransactionIdByKey('deposit'),
                'fawaterk-' . $locked->id
            );

            $order = $this->order->createUserOrder(
                $user,
                $orderItems,
                $shipping['address'] ?? $user->address,
                $shipping['country_id'] ?? $user->country_id,
                $shipping['city_id'] ?? $user->city_id,
                0,
                0,
                $shipping['mobile'] ?? $user->mobile,
                $shipping['other_person_name'] ?? ($user->fullname ?? 'Customer'),
                $shipping['other_person_mobile'] ?? ($shipping['mobile'] ?? $user->mobile),
                $shipping['suit_hours'] ?? '09 AM : 12 PM'
            );

            if (!empty($snapshot['promo_code_id']) || !empty($snapshot['discount_amount'])) {
                $discountAmount = (float)($snapshot['discount_amount'] ?? 0);
                $order->update([
                    'promo_code_id' => $snapshot['promo_code_id'] ?? null,
                    'promo_code' => $snapshot['promo_code'] ?? null,
                    'discount_amount' => $discountAmount,
                ]);

                if (!empty($snapshot['promo_code_id']) && $discountAmount > 0) {
                    $promo = \App\Entities\PromoCode::find($snapshot['promo_code_id']);
                    if ($promo) {
                        app(\App\Services\PromoCodeService::class)->recordUsage(
                            $promo,
                            $order,
                            $user,
                            (float)($snapshot['original_cost'] ?? $cost),
                            $discountAmount,
                            (float)($snapshot['cost'] ?? $cost),
                            'fawaterk',
                            $order->buyer_country_group_id
                        );
                    }
                }
            }

            $this->transaction->addTransaction(
                $user->id,
                0,
                $cost,
                $bv * -1,
                $user->getTransactionIdByKey('purchases'),
                $order->id
            );

            foreach ((array) ($snapshot['selected_recorded_courses'] ?? []) as $rcId) {
                UserRecordedCourse::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'recorded_course_id' => $rcId,
                ]);
            }

            foreach ((array) ($snapshot['selected_courses'] ?? []) as $courseId) {
                if (!Course::find($courseId)) {
                    continue;
                }
                UserCourse::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'course_id' => $courseId,
                    'status' => 0,
                ]);
            }

            OrderCreated::dispatch($order, $user, 1);

            $locked->status = 'paid';
            $locked->order_id = $order->id;
            $locked->paid_at = Carbon::now();
            $locked->invoice_id = $webhookData['invoice_id'] ?? $locked->invoice_id;
            $locked->invoice_key = $webhookData['invoice_key'] ?? ($webhookData['invoiceKey'] ?? $locked->invoice_key);
            $locked->payment_method = $webhookData['payment_method'] ?? ($webhookData['paymentMethod'] ?? $locked->payment_method);
            $locked->reference_number = $webhookData['referenceNumber']
                ?? ($webhookData['reference_number'] ?? $locked->reference_number);
            if (!empty($webhookData)) {
                $locked->webhook_payload = $webhookData;
            }
            $locked->save();

            Log::info('Fawaterk payment fulfilled', [
                'payment_id' => $locked->id,
                'order_id' => $order->id,
                'user_id' => $user->id,
            ]);

            return $locked->fresh(['user', 'order']);
        });
    }

    /**
     * @param array $snapshot
     * @return \Illuminate\Support\Collection
     */
    protected function buildOrderItems(array $snapshot)
    {
        $items = collect();
        foreach ((array) ($snapshot['items'] ?? []) as $row) {
            $product = Product::find($row['product_id'] ?? 0);
            $variation = ProductVariation::find($row['variation_id'] ?? 0);
            if (!$product || !$variation) {
                continue;
            }
            $items->push([
                'product' => $product,
                'variation' => $variation,
                'quantity' => (int) ($row['quantity'] ?? 1),
                'price' => (float) ($row['price'] ?? $product->product_price),
                'bv' => (float) ($row['bv'] ?? $product->product_bv),
            ]);
        }
        return $items;
    }

    public function markFailed(FawaterkPayment $payment, array $payload = []): FawaterkPayment
    {
        if ($payment->isPaid()) {
            return $payment;
        }

        $payment->status = 'failed';
        $payment->failed_at = Carbon::now();
        if (!empty($payload)) {
            $payment->webhook_payload = $payload;
        }
        $payment->save();

        return $payment;
    }
}
