<?php

namespace App\Services\Support;

use App\Entities\SupportDepartment;
use App\Entities\SupportSubdepartment;

class SupportIntentService
{
    public function normalizedText(?string $text): string
    {
        $text = (string) $text;
        $text = mb_strtolower($text);
        $text = preg_replace('/\s+/u', ' ', trim($text));

        return $text;
    }

    public function needsWeek(?SupportDepartment $department, ?SupportSubdepartment $subdepartment): bool
    {
        if ($subdepartment && $subdepartment->requires_week) {
            return true;
        }

        return $department ? (bool) $department->requires_week : false;
    }

    public function defaultSubject(SupportDepartment $department, ?SupportSubdepartment $subdepartment = null): string
    {
        $parts = [$department->displayName()];

        if ($subdepartment) {
            $parts[] = $subdepartment->displayName();
        }

        return implode(' - ', $parts);
    }

    public function wantsMoneyStatement(?string $text): bool
    {
        $normalized = $this->normalizedText($text);
        if ($normalized === '') {
            return false;
        }

        $needles = [
            'كشف حساب',
            'كشف رصيد',
            'كشف الحركات',
            'كشف حركات',
            'كشف الاموال',
            'كشف الأموال',
            'حركات الرصيد',
            'حركات رصيد',
            'حركة الرصيد',
            'حركة رصيد',
            'حركات الاموال',
            'حركات الأموال',
            'حركات الفلوس',
            'تفاصيل الحركات',
            'تقرير الحركات',
            'تقرير الرصيد',
            'account statement',
            'wallet statement',
            'transaction history',
            'money statement',
            'statement of account',
        ];

        foreach ($needles as $needle) {
            if (mb_strpos($normalized, $needle) !== false) {
                return true;
            }
        }

        return false;
    }
}
