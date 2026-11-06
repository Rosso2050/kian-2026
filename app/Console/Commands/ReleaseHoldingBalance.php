<?php

namespace App\Console\Commands;

use App\Entities\Transaction;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReleaseHoldingBalance extends Command
{
    protected $signature = 'release-holding-balance';
    protected $description = 'Release holding balance transactions with affecting date today or older';

    public function handle()
    {
        $today = Carbon::today()->toDateString();

        $query = Transaction::query()
            ->where('toId', -3)
            ->where('type', 1)
            ->whereNotNull('affecting')
            ->where('affecting', '<=', $today);

        $rows = $query->get(['id', 'fromId', 'cashAmount']);
        $count = (int)$rows->count();
        $deleted = 0;

        foreach ($rows->groupBy('fromId') as $fromId => $items) {
            $fromId = (int)$fromId;
            $amount = (float)$items->sum('cashAmount');
            $ids = $items->pluck('id')->map(function ($v) {
                return (int)$v;
            })->toArray();

            DB::transaction(function () use ($fromId, $amount, $ids, &$deleted) {
                $user = User::find($fromId);
                $deleted += (int)Transaction::whereIntegerInRaw('id', $ids)->delete();
                if ($user && $amount > 0) {
                    checkInstallment($user, $amount);
                }
            });
        }

        $this->info("Matched: {$count}");
        $this->info("Deleted: {$deleted}");

        return 0;
    }
}
