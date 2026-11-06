<?php

namespace App\Console\Commands;

use App\Entities\Course;
use App\Entities\Product;
use App\Entities\ProductVariation;
use App\Entities\User;
use App\Entities\UserCourse;
use App\Events\OrderCreated;
use App\Repositories\OrderRepositoryEloquent;
use App\Repositories\TransactionRepositoryEloquent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestAnnualExpiredBvOrders extends Command
{
    protected $signature = 'test:annual-expired-bv-orders
        {--buyer=kn0433 : Buyer ref_id}
        {--product-id=28 : Product id}';

    protected $description = 'Create a test order for a buyer with a product';

    public function handle(
        OrderRepositoryEloquent $orderRepository,
        TransactionRepositoryEloquent $transactionRepository
    ): int {
        $buyer = User::where('ref_id', $this->option('buyer'))->first();
        if (!$buyer) {
            $this->error('Buyer not found.');
            return 1;
        }

        $product = Product::find((int) $this->option('product-id'));
        if (!$product) {
            $this->error('Product not found.');
            return 1;
        }

        $variation = ProductVariation::where('product_id', $product->id)->first();
        if (!$variation) {
            $this->error('Product has no variation.');
            return 1;
        }

        $order = DB::transaction(function () use ($buyer, $product, $variation, $orderRepository, $transactionRepository) {
            $items = collect([[
                'product' => $product,
                'variation' => $variation,
                'quantity' => 1,
                'price' => (float) $product->product_price,
                'bv' => (float) $product->product_bv,
            ]]);

            $order = $orderRepository->createUserOrder(
                $buyer,
                $items,
                $buyer->address ?: 'test address',
                $buyer->country_id ?: 1,
                $buyer->city_id ?: 1,
                0,
                0,
                $buyer->mobile ?: '0000000000',
                'Test Order',
                $buyer->mobile ?: '0000000000',
                '10-12'
            );

            $transactionRepository->addTransaction(
                $buyer->id,
                0,
                (float) $product->product_price,
                (float) $product->product_bv * -1,
                $buyer->getTransactionIdByKey('purchases'),
                $order->id
            );

            $requiredCourses = (int) ($product->has_course ?? 0);
            if ($requiredCourses > 0) {
                $courseIds = Course::where('status', 1)->orderBy('id')->limit($requiredCourses)->pluck('id');
                if ($courseIds->count() < $requiredCourses) {
                    $courseIds = Course::orderBy('id')->limit($requiredCourses)->pluck('id');
                }
                foreach ($courseIds as $courseId) {
                    UserCourse::create([
                        'user_id' => $buyer->id,
                        'order_id' => $order->id,
                        'course_id' => $courseId,
                        'status' => 0,
                    ]);
                }
            }

            OrderCreated::dispatch($order->fresh(['items']), $buyer, 1);

            return $order->fresh(['items']);
        });

        $this->info("Order #{$order->id} created for {$buyer->ref_id} with product #{$product->id} (bv={$product->product_bv}).");

        return 0;
    }
}
