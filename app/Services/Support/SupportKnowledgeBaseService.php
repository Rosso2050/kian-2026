<?php

namespace App\Services\Support;

use App\Entities\Question;
use App\Entities\SupportDepartment;
use App\Entities\SupportMessage;
use App\Entities\SupportResponsePlaybook;
use App\Entities\SupportSubdepartment;
use App\Entities\SupportTicket;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SupportKnowledgeBaseService
{
    protected array $stopWords = [
        'and', 'or', 'the', 'to', 'of', 'in', 'on', 'for', 'with', 'is', 'are', 'a', 'an', 'this', 'that',
        'من', 'في', 'على', 'الى', 'إلى', 'عن', 'مع', 'هذا', 'هذه', 'ذلك', 'تلك', 'انا', 'أنا', 'هو', 'هي',
        'كيف', 'لماذا', 'ليش', 'please', 'help', 'problem', 'issue', 'مشكلة', 'استفسار', 'سؤال', 'ارجو', 'عايز', 'أريد',
    ];

    public function refreshKnowledgeBase(int $legacyLimit = 2000): int
    {
        $count = 0;

        foreach ($this->legacyRows($legacyLimit) as $row) {
            $classification = $this->classifyText($row['text']);
            if (!$classification['department']) {
                continue;
            }

            $keywords = $this->extractKeywords($row['text']);
            if (empty($keywords)) {
                continue;
            }

            $title = $classification['subdepartment'] ? $classification['subdepartment']->displayName() : $classification['department']->displayName();

            SupportResponsePlaybook::query()->updateOrCreate([
                'support_department_id' => $classification['department']->id,
                'support_subdepartment_id' => $classification['subdepartment']?->id,
                'title' => $title,
            ], [
                'source_type' => $row['source_type'],
                'trigger_keywords' => $keywords,
                'response_template' => $row['response'] ?: $this->buildFallbackResponse($classification['department'], $classification['subdepartment']),
                'follow_up_template' => __('lang.support_follow_up'),
                'requires_week' => (int) ($classification['department']->requires_week || ($classification['subdepartment']->requires_week ?? false)),
                'auto_enabled' => 1,
                'confidence_threshold' => $classification['confidence_threshold'],
                'sample_count' => $row['sample_count'],
                'last_refreshed_at' => now(),
            ]);

            $count++;
        }

        return $count;
    }

    public function classifyText(string $text): array
    {
        $text = $this->normalize($text);
        $tokens = $this->extractKeywords($text);
        $departments = SupportDepartment::query()
            ->where('is_active', 1)
            ->with(['subdepartments' => function ($q) {
                $q->where('is_active', 1);
            }])
            ->get();

        $best = [
            'department' => null,
            'subdepartment' => null,
            'playbook' => null,
            'score' => 0,
            'confidence_threshold' => 0.65,
        ];

        foreach ($departments as $department) {
            foreach ($department->subdepartments as $subdepartment) {
                $score = $this->scoreTokens($tokens, array_merge(
                    $this->departmentKeywords($department->slug),
                    $this->subdepartmentKeywords($subdepartment->slug),
                    $this->playbookKeywords($department->id, $subdepartment->id)
                ));

                if ($score > $best['score']) {
                    $best = [
                        'department' => $department,
                        'subdepartment' => $subdepartment,
                        'playbook' => $this->bestPlaybook($department->id, $subdepartment->id),
                        'score' => $score,
                        'confidence_threshold' => 0.65,
                    ];
                }
            }

            $score = $this->scoreTokens($tokens, array_merge(
                $this->departmentKeywords($department->slug),
                $this->playbookKeywords($department->id, null)
            ));
            if ($score > $best['score']) {
                $best = [
                    'department' => $department,
                    'subdepartment' => null,
                    'playbook' => $this->bestPlaybook($department->id, null),
                    'score' => $score,
                    'confidence_threshold' => 0.55,
                ];
            }
        }

        return $best + [
            'tokens' => $tokens,
            'normalized' => $text,
        ];
    }

    public function getSuggestedOptions(string $text, int $limit = 5): array
    {
        $text = $this->normalize($text);
        $tokens = $this->extractKeywords($text);

        $options = collect();
        $departments = SupportDepartment::query()->with('subdepartments')->where('is_active', 1)->get();

        foreach ($departments as $department) {
            $departmentScore = $this->scoreTokens($tokens, $this->departmentKeywords($department->slug));
            $options->push([
                'type' => 'department',
                'id' => $department->id,
                'label' => $department->displayName(),
                'score' => $departmentScore,
            ]);

            foreach ($department->subdepartments as $subdepartment) {
                $options->push([
                    'type' => 'subdepartment',
                    'id' => $subdepartment->id,
                    'department_id' => $department->id,
                    'label' => $subdepartment->displayName(),
                    'score' => $this->scoreTokens($tokens, array_merge(
                        $this->departmentKeywords($department->slug),
                        $this->subdepartmentKeywords($subdepartment->slug)
                    )),
                ]);
            }
        }

        return $options->sortByDesc('score')->take($limit)->values()->all();
    }

    protected function bestPlaybook(int $departmentId, ?int $subdepartmentId): ?SupportResponsePlaybook
    {
        return SupportResponsePlaybook::query()
            ->where('support_department_id', $departmentId)
            ->when($subdepartmentId, fn ($q) => $q->where('support_subdepartment_id', $subdepartmentId))
            ->where('auto_enabled', 1)
            ->orderByDesc('sample_count')
            ->first();
    }

    protected function playbookKeywords(int $departmentId, ?int $subdepartmentId): array
    {
        $book = $this->bestPlaybook($departmentId, $subdepartmentId);
        if (!$book || empty($book->trigger_keywords)) {
            return [];
        }

        $keywords = is_array($book->trigger_keywords)
            ? $book->trigger_keywords
            : json_decode($book->trigger_keywords, true);

        return is_array($keywords) ? $keywords : [];
    }

    protected function legacyRows(int $limit): Collection
    {
        $rows = collect();

        Question::query()
            ->whereNotNull('message')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->each(function ($question) use ($rows) {
                $rows->push([
                    'source_type' => 'legacy',
                    'text' => trim((string) $question->message),
                    'response' => $question->answer,
                    'sample_count' => 1,
                ]);
            });

        SupportMessage::query()
            ->where('type', 'admin')
            ->whereNotNull('message')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->each(function ($message) use ($rows) {
                $rows->push([
                    'source_type' => 'derived',
                    'text' => trim((string) $message->message),
                    'response' => $message->message,
                    'sample_count' => 1,
                ]);
            });

        return $rows;
    }

    protected function buildFallbackResponse(?SupportDepartment $department, ?SupportSubdepartment $subdepartment): string
    {
        $name = $subdepartment ? $subdepartment->displayName() : ($department ? $department->displayName() : __('lang.support_center'));

        return __('lang.support_kb_received', ['topic' => $name]);
    }

    protected function normalize(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', trim($text));

        return $text;
    }

    protected function extractKeywords(string $text): array
    {
        $parts = preg_split('/\s+/u', $this->normalize($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $parts = array_filter($parts, function ($part) {
            return mb_strlen($part, 'UTF-8') >= 3 && !in_array($part, $this->stopWords, true);
        });

        return array_values(array_unique($parts));
    }

    protected function scoreTokens(array $tokens, array $keywords): float
    {
        if (!$tokens || !$keywords) {
            return 0.0;
        }

        $tokens = array_values(array_unique(array_map([$this, 'normalizeToken'], $tokens)));
        $keywords = array_values(array_unique(array_map([$this, 'normalizeToken'], $keywords)));

        $matches = count(array_intersect($tokens, $keywords));
        $base = max(count($keywords), 1);

        return round($matches / $base, 4);
    }

    protected function normalizeToken(string $token): string
    {
        return trim(mb_strtolower($token, 'UTF-8'));
    }

    protected function departmentKeywords(string $slug): array
    {
        return match ($slug) {
            'account-balance' => ['رصيد', 'balance', 'wallet', 'ec', 'available', 'موجود', 'حساب', 'money', 'cash', 'كشف', 'حركات', 'statement'],
            'commissions' => ['عمولة', 'commission', 'checks', 'binary', 'direct', 'promo', 'bonus', 'توازن', 'week', 'الأسبوع'],
            'packages' => ['باقة', 'package', 'purchase', 'activate', 'renew', 'تفعيل', 'تجديد', 'membership'],
            'promotions' => ['promo', 'برومو', 'coupon', 'discount', 'reward', 'offer', 'عرض', 'كود'],
            'payments' => ['payment', 'دفع', 'online', 'money', 'balance', 'transfer', 'cashback', 'خصم'],
            'technical-support' => ['error', 'bug', 'tech', 'technical', 'site', 'login', 'مشكلة', 'خطأ', 'تعطل'],
            default => ['other', 'اخرى', 'أخرى', 'استفسار', 'سؤال'],
        };
    }

    protected function subdepartmentKeywords(string $slug): array
    {
        return match ($slug) {
            'money-balance' => ['money', 'wallet', 'cash', 'ec', 'رصيد', 'فلوس', 'كشف', 'حركات', 'statement'],
            'purchase-balance' => ['purchase', 'pc', 'مشتريات', 'buy', 'رصيد مشتريات'],
            'available-balance' => ['available', 'balance', 'متاح', 'الرصيد المتاح'],
            'withdrawal' => ['withdraw', 'سحب', 'withdrawal'],
            'deposit' => ['deposit', 'إيداع', 'ايداع'],
            'balance-commission' => ['tawazun', 'balance', 'binary', 'checks', 'توازن', 'عمولة التوازن'],
            'direct-commission' => ['direct', 'direct commission', 'عمولة مباشرة'],
            'promo' => ['promo', 'برومو', 'promo commission'],
            'bonus' => ['bonus', 'بونص', 'مكافأة'],
            'buy-package' => ['buy', 'purchase', 'buy package', 'شراء باقة'],
            'activate-package' => ['activate', 'تفعيل', 'activate package'],
            'renew-package' => ['renew', 'تجديد', 'renew package'],
            'package-issue' => ['package issue', 'مشكلة باقة', 'باقة'],
            'payment' => ['payment', 'دفع', 'عملية دفع'],
            'payment-issue' => ['payment issue', 'transaction', 'عملية', 'مشكلة دفع'],
            'deduct-from-balance' => ['balance deduction', 'خصم', 'balance'],
            'online-payment' => ['online payment', 'دفع اونلاين', 'gateway', 'fawaterk'],
            'website' => ['site', 'website', 'موقع'],
            'account' => ['account', 'login', 'حساب'],
            'login' => ['login', 'تسجيل دخول', 'password', 'pin'],
            'page' => ['page', 'صفحة'],
            'system-error' => ['error', 'bug', 'خطأ'],
            default => ['other'],
        };
    }
}
