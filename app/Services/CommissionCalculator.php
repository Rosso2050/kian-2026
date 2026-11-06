<?php

namespace App\Services;

class CommissionCalculator
{
    public static function finalOverpaidBv(int $totalLeft, int $totalRight, int $bvPerCheck, int $checkCount): int
    {
        $consumed = $checkCount * $bvPerCheck;
        $overpaidLeft = $consumed - $totalLeft;
        $overpaidRight = $consumed - $totalRight;
        return max(0, max($overpaidLeft, $overpaidRight));
    }

    public static function totalOverpaymentAmount(int $finalOverpaidBv, int $bvPerCheck, int $checkValue): int
    {
        if ($bvPerCheck <= 0) return 0;
        $checks = (int)ceil($finalOverpaidBv / $bvPerCheck);
        return $checks * $checkValue;
    }

    public static function deltaOverpaidBv(int $prevOverpaidBv, int $currentOverpaidBv): int
    {
        return max(0, $currentOverpaidBv - $prevOverpaidBv);
    }

    public static function extraPaidChecks(int $paidThisWeek, int $earnedPairs, int $consumedBefore, int $maxOut): int
    {
        $remaining = max(0, $earnedPairs - $consumedBefore);
        $allowed = $maxOut > 0 ? min($maxOut, $remaining) : $remaining;

        return max(0, $paidThisWeek - $allowed);
    }

    public static function supposedPairsFromSales(float $leftBv, float $rightBv, int $bvPerPair, int $consumedBefore): int
    {
        if ($bvPerPair <= 0) {
            return 0;
        }

        $earnedPairs = (int) floor(min($leftBv, $rightBv) / $bvPerPair);

        return max(0, $earnedPairs - $consumedBefore);
    }

    public static function extraChecksFromSales(int $paidThisWeek, int $supposedThisWeek): int
    {
        return max(0, $paidThisWeek - $supposedThisWeek);
    }

    public static function extraFromCarry(int $paidCount, int $carryUnused, int $newPairs): array
    {
        $allowed = max(0, $carryUnused) + max(0, $newPairs);
        $extra = min($paidCount, max(0, $paidCount - $allowed));
        $carryAfter = max(0, $allowed - $paidCount);

        return [
            'allowed' => $allowed,
            'extra' => $extra,
            'carry' => $carryAfter,
        ];
    }
}
