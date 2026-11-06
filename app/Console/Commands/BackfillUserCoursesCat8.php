<?php

namespace App\Console\Commands;

use App\Entities\Course;
use App\Entities\UserCourse;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillUserCoursesCat8 extends Command
{
    protected $signature = 'user-courses:backfill-cat8 
        {--dry-run : Do not write anything, only report}
        {--chunk=500 : Chunk size for processing}
        {--limit=0 : Stop after processing N orders (0 = no limit)}
        {--from=2026-01-01 : Only process orders with timestamp on/after this date (Y-m-d)}
        {--order-id= : Process a single order id}
        {--user-id= : Process only orders for this user id}';

    protected $description = 'Create missing user_courses for users who bought products with has_course > 0 and product_cat = 8';

    public function handle()
    {
        $dryRun = (bool)$this->option('dry-run');
        $chunkSize = max(1, (int)$this->option('chunk'));
        $limit = max(0, (int)$this->option('limit'));
        $from = (string)$this->option('from');
        $orderId = $this->option('order-id');
        $userId = $this->option('user-id');

        $fallbackCourseId = Course::where('status', 1)->orderBy('id')->value('id')
            ?: Course::orderBy('id')->value('id');

        if (!$fallbackCourseId) {
            $this->error('No courses found in database. Cannot backfill user_courses.');
            return 1;
        }

        $query = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('products.has_course', '>', 0)
            ->where('products.product_cat', '=', 8)
            ->where('orders.timestamp', '>=', $from . ' 00:00:00')
            ->select([
                'orders.id as order_id',
                'orders.user_id as user_id',
                DB::raw('SUM(CAST(products.has_course AS SIGNED) * CAST(order_items.quantity AS SIGNED)) as required_count'),
            ])
            ->groupBy('orders.id', 'orders.user_id')
            ->orderBy('orders.id');

        if (!empty($orderId)) {
            $query->where('orders.id', '=', (int)$orderId);
        }

        if (!empty($userId)) {
            $query->where('orders.user_id', '=', (int)$userId);
        }

        $processedOrders = 0;
        $createdTotal = 0;
        $skippedTotal = 0;

        $this->info('Scanning orders...');

        $query->chunk($chunkSize, function ($rows) use (
            $dryRun,
            $limit,
            $fallbackCourseId,
            &$processedOrders,
            &$createdTotal,
            &$skippedTotal
        ) {
            foreach ($rows as $row) {
                $processedOrders++;
                if ($limit > 0 && $processedOrders > $limit) {
                    return false;
                }

                $required = (int)($row->required_count ?? 0);
                if ($required <= 0) {
                    $skippedTotal++;
                    continue;
                }

                $existing = UserCourse::where('order_id', (int)$row->order_id)
                    ->where('user_id', (int)$row->user_id)
                    ->count();

                if ($existing >= $required) {
                    $skippedTotal++;
                    continue;
                }

                $missing = $required - $existing;

                if ($dryRun) {
                    $createdTotal += $missing;
                    $this->line("DRY RUN: order_id={$row->order_id} user_id={$row->user_id} missing={$missing}");
                    continue;
                }

                DB::transaction(function () use ($row, $missing, $fallbackCourseId, &$createdTotal) {
                    for ($i = 0; $i < $missing; $i++) {
                        UserCourse::create([
                            'user_id' => (int)$row->user_id,
                            'order_id' => (int)$row->order_id,
                            'course_id' => (int)$fallbackCourseId,
                            'status' => 0,
                        ]);
                        $createdTotal++;
                    }
                });

                $this->line("CREATED: order_id={$row->order_id} user_id={$row->user_id} count={$missing}");
            }
        });

        $this->line('');
        $this->info("Processed orders: {$processedOrders}");
        $this->info("Created user_courses: {$createdTotal}" . ($dryRun ? ' (dry run)' : ''));
        $this->info("Skipped orders: {$skippedTotal}");

        return 0;
    }
}
