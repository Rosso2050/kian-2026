<?php

namespace App\Services\Support;

use App\Entities\SupportDepartment;
use App\Entities\SupportMessage;
use App\Entities\SupportSetting;
use App\Entities\SupportSubdepartment;
use App\Entities\SupportTicket;
use App\Entities\Transaction;
use App\Services\Support\SupportKnowledgeBaseService;
use Carbon\Carbon;

class SupportAutomationService
{
    public function __construct(
        protected SupportKnowledgeBaseService $knowledgeBaseService,
        protected SupportIntentService $intentService
    ) {
    }

    public function analyze(SupportTicket $ticket, SupportMessage $message): array
    {
        $settings = SupportSetting::current();
        if (!$settings->auto_response_enabled || !$ticket->auto_response_enabled) {
            return $this->manualReview('automatic responses disabled');
        }

        $ticket->loadMissing(['customer', 'department', 'subdepartment', 'week']);

        $department = $ticket->department;
        $subdepartment = $ticket->subdepartment;
        $messageText = (string) $message->message;

        if (!$department || !$ticket->customer) {
            return $this->manualReview('missing ticket context');
        }

        if ($this->intentService->wantsMoneyStatement($messageText)) {
            return $this->handleMoneyStatement($ticket);
        }

        if ($department->slug === 'account-balance') {
            return $this->handleBalance($ticket, $subdepartment);
        }

        if ($department->slug === 'commissions') {
            return $this->handleCommissions($ticket, $subdepartment);
        }

        $classification = $this->knowledgeBaseService->classifyText($messageText);
        $playbook = $classification['playbook'] ?? null;

        if ($playbook && (float) $classification['score'] >= (float) $playbook->confidence_threshold) {
            return $this->playbookResponse($ticket, $playbook->response_template ?: null, $playbook->follow_up_template ?: null, [
                'score' => $classification['score'],
                'department' => optional($classification['department'])->slug,
                'subdepartment' => optional($classification['subdepartment'])->slug,
                'source' => 'knowledge_base',
            ]);
        }

        if ($department->slug === 'payments') {
            return $this->handlePayments($ticket, $subdepartment);
        }

        if (in_array($department->slug, ['packages', 'promotions', 'technical-support', 'other'], true)) {
            $suggested = $this->knowledgeBaseService->getSuggestedOptions($messageText, 3);
            $text = $playbook?->response_template ?: $this->buildContextualResponse($department, $subdepartment, $suggested);

            return $this->playbookResponse($ticket, $text, __('lang.support_follow_up'), [
                'score' => $classification['score'] ?? 0,
                'department' => $department->slug,
                'subdepartment' => $subdepartment?->slug,
                'suggested' => $suggested,
                'source' => 'knowledge_base_fallback',
            ]);
        }

        return $this->manualReview('no automatic handler for department');
    }

    protected function handleMoneyStatement(SupportTicket $ticket): array
    {
        $user = $ticket->customer;
        $from = Carbon::now()->subMonth()->startOfDay();
        $to = Carbon::now()->endOfDay();
        $currency = __('lang.egp');
        $current = number_format((float) $user->balance('ec'), 2);

        $inTypes = [
            $user->getTransactionIdByKey('deposit'),
            $user->getTransactionIdByKey('direct_transfer'),
            $user->getTransactionIdByKey('checks'),
            $user->getTransactionIdByKey('bonuses'),
            $user->getTransactionIdByKey('direct_commission'),
            $user->getTransactionIdByKey('expired_em'),
            $user->getTransactionIdByKey('matching_bonus'),
            $user->getTransactionIdByKey('installment'),
        ];
        $outTypes = [
            $user->getTransactionIdByKey('expired_em'),
            $user->getTransactionIdByKey('purchases'),
            $user->getTransactionIdByKey('direct_transfer'),
        ];

        $incoming = Transaction::query()
            ->where('toId', $user->id)
            ->whereIn('type', $inTypes)
            ->whereBetween('timestamp', [$from, $to])
            ->orderBy('timestamp')
            ->get();

        $outgoing = Transaction::query()
            ->where('fromId', $user->id)
            ->whereIn('type', $outTypes)
            ->whereBetween('timestamp', [$from, $to])
            ->orderBy('timestamp')
            ->get();

        $rows = collect();
        foreach ($incoming as $item) {
            $rows->push([
                'timestamp' => $item->timestamp,
                'direction' => 'in',
                'amount' => (float) $item->cashAmount,
                'type' => (int) $item->type,
                'holding' => (int) $item->fromId === -3 || (int) $item->toId === -3,
            ]);
        }
        foreach ($outgoing as $item) {
            $rows->push([
                'timestamp' => $item->timestamp,
                'direction' => 'out',
                'amount' => (float) $item->cashAmount,
                'type' => (int) $item->type,
                'holding' => (int) $item->toId === -3,
            ]);
        }

        $rows = $rows->sortBy('timestamp')->values();
        $totalIn = (float) $rows->where('direction', 'in')->sum('amount');
        $totalOut = (float) $rows->where('direction', 'out')->sum('amount');
        $limit = 40;
        $extra = max(0, $rows->count() - $limit);
        $visible = $rows->slice(-$limit)->values();

        $lines = [
            __('lang.support_statement_title'),
            __('lang.support_statement_period', [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
            ]),
            __('lang.support_statement_current_balance', [
                'amount' => $current,
                'currency' => $currency,
            ]),
            '',
        ];

        if ($visible->isEmpty()) {
            $lines[] = __('lang.support_statement_empty');
        } else {
            foreach ($visible as $row) {
                $date = $row['timestamp'] instanceof Carbon
                    ? $row['timestamp']->format('Y-m-d H:i')
                    : Carbon::parse($row['timestamp'])->format('Y-m-d H:i');
                $direction = $row['direction'] === 'in' ? __('lang.support_statement_in') : __('lang.support_statement_out');
                $type = $row['holding']
                    ? __('lang.support_tx_holding')
                    : $this->moneyStatementTypeLabel($row['type']);
                $lines[] = $date . ' | ' . $type . ' | ' . $direction . ' | ' . number_format($row['amount'], 2) . ' ' . $currency;
            }

            if ($extra > 0) {
                $lines[] = __('lang.support_statement_more', ['count' => $extra]);
            }
        }

        $lines[] = '';
        $lines[] = __('lang.support_statement_total_in', [
            'amount' => number_format($totalIn, 2),
            'currency' => $currency,
        ]);
        $lines[] = __('lang.support_statement_total_out', [
            'amount' => number_format($totalOut, 2),
            'currency' => $currency,
        ]);

        return $this->playbookResponse($ticket, implode("\n", $lines), __('lang.support_follow_up'), [
            'type' => 'money_statement',
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'count' => $rows->count(),
            'total_in' => $totalIn,
            'total_out' => $totalOut,
        ]);
    }

    protected function moneyStatementTypeLabel(int $type): string
    {
        $map = [
            1 => 'support_tx_direct_transfer',
            3 => 'support_tx_purchases',
            5 => 'support_tx_checks',
            7 => 'support_tx_bonuses',
            8 => 'support_tx_direct_commission',
            9 => 'support_tx_expired_em',
            21 => 'support_tx_installment',
            22 => 'support_tx_matching_bonus',
            25 => 'support_tx_deposit',
        ];

        return isset($map[$type]) ? __('lang.' . $map[$type]) : __('lang.support_tx_other');
    }

    protected function handleBalance(SupportTicket $ticket, ?SupportSubdepartment $subdepartment): array
    {
        $user = $ticket->customer;
        $subSlug = optional($subdepartment)->slug;

        if (in_array($subSlug, ['money-balance', 'available-balance', null], true)) {
            $amount = (float) $user->balance('ec');

            return $this->resolved(
                __('lang.support_money_balance_msg', [
                    'amount' => number_format($amount, 2),
                    'currency' => __('lang.egp'),
                ]),
                ['actual' => $amount, 'type' => 'money_balance']
            );
        }

        if ($subSlug === 'purchase-balance') {
            $balances = purchaseCalc($user, true);
            $amount = (float) $balances->sum('amount');

            return $this->resolved(
                __('lang.support_purchase_balance_msg', [
                    'amount' => number_format($amount, 2),
                    'currency' => __('lang.egp'),
                ]),
                ['actual' => $amount, 'type' => 'purchase_balance']
            );
        }

        return $this->manualReview('unsupported balance subdepartment');
    }

    protected function handleCommissions(SupportTicket $ticket, ?SupportSubdepartment $subdepartment): array
    {
        if (!$ticket->week || !$ticket->week->start_date || !$ticket->week->end_date) {
            return $this->manualReview('missing week');
        }

        $user = $ticket->customer;
        $weekStart = Carbon::parse($ticket->week->start_date)->startOfDay();
        $weekEnd = Carbon::parse($ticket->week->end_date)->endOfDay();
        $subSlug = optional($subdepartment)->slug;

        if ($subSlug === 'balance-commission') {
            $expected = (float) get_user_binary_check_amount($user);
            $actual = (float) Transaction::query()
                ->where('toId', $user->id)
                ->where('type', 5)
                ->whereBetween('timestamp', [$weekStart, $weekEnd])
                ->sum('cashAmount');

            if (abs($expected - $actual) <= 0.01) {
                return $this->resolved(
                    __('lang.support_binary_reviewed', [
                        'week' => $ticket->week->id,
                        'amount' => number_format($actual, 2),
                        'currency' => __('lang.egp'),
                    ]),
                    [
                        'type' => 'balance_commission',
                        'expected' => $expected,
                        'actual' => $actual,
                        'result' => 'matched',
                    ]
                );
            }

            return $this->escalate(
                __('lang.support_escalated_customer'),
                [
                    'type' => 'balance_commission',
                    'expected' => $expected,
                    'actual' => $actual,
                    'result' => 'discrepancy',
                ],
                __('lang.support_escalation_internal', [
                    'customer' => $user->fullname,
                    'week' => $ticket->week->id,
                    'expected' => number_format($expected, 2),
                    'actual' => number_format($actual, 2),
                ])
            );
        }

        if ($subSlug === 'direct-commission') {
            $actual = (float) Transaction::query()
                ->where('toId', $user->id)
                ->whereIn('type', [7, 8, 22])
                ->whereBetween('timestamp', [$weekStart, $weekEnd])
                ->sum('cashAmount');

            return $this->resolved(
                __('lang.support_direct_reviewed', [
                    'week' => $ticket->week->id,
                    'amount' => number_format($actual, 2),
                    'currency' => __('lang.egp'),
                ]),
                ['type' => 'direct_commission', 'actual' => $actual]
            );
        }

        return $this->manualReview('unsupported commission subdepartment');
    }

    protected function handlePayments(SupportTicket $ticket, ?SupportSubdepartment $subdepartment): array
    {
        $subSlug = optional($subdepartment)->slug;

        if ($subSlug === 'online-payment') {
            $enabled = (bool) optional(\App\Entities\PaymentMethodSetting::current())->fawaterk_enabled;

            if (!$enabled) {
                return $this->playbookResponse(
                    $ticket,
                    __('lang.support_online_payment_disabled'),
                    __('lang.support_follow_up'),
                    ['type' => 'online_payment_disabled', 'enabled' => false]
                );
            }

            return $this->playbookResponse(
                $ticket,
                __('lang.support_online_payment_enabled'),
                __('lang.support_follow_up'),
                ['type' => 'online_payment_enabled', 'enabled' => true]
            );
        }

        return $this->playbookResponse(
            $ticket,
            __('lang.support_payment_received'),
            __('lang.support_follow_up'),
            ['type' => 'payment_general']
        );
    }

    protected function resolved(string $message, array $meta = []): array
    {
        return [
            'handled' => true,
            'requires_manual_review' => false,
            'status' => 'resolved',
            'priority' => 'normal',
            'customer_message' => $message,
            'system_message' => __('lang.support_follow_up'),
            'meta' => $meta,
        ];
    }

    protected function playbookResponse(SupportTicket $ticket, ?string $customerMessage, ?string $followUp, array $meta = []): array
    {
        return [
            'handled' => true,
            'requires_manual_review' => false,
            'status' => 'waiting_for_customer',
            'priority' => 'normal',
            'customer_message' => $customerMessage ?: __('lang.support_request_received'),
            'system_message' => $followUp ?: __('lang.support_follow_up'),
            'meta' => $meta,
        ];
    }

    protected function buildContextualResponse(SupportDepartment $department, ?SupportSubdepartment $subdepartment, array $suggested = []): string
    {
        $topic = $subdepartment ? $subdepartment->displayName() : $department->displayName();
        $separator = app()->getLocale() === 'ar' ? '، ' : ', ';
        $hint = !empty($suggested) ? __('lang.support_contextual_hint', ['items' => implode($separator, array_map(fn ($item) => $item['label'], $suggested))]) : '';

        return __('lang.support_contextual_response', ['topic' => $topic, 'hint' => $hint]);
    }

    protected function escalate(string $customerMessage, array $meta, string $internalNote): array
    {
        return [
            'handled' => true,
            'requires_manual_review' => true,
            'status' => 'waiting_for_support',
            'priority' => 'high',
            'customer_message' => $customerMessage,
            'system_message' => null,
            'internal_note' => $internalNote,
            'meta' => $meta,
        ];
    }

    protected function manualReview(string $reason): array
    {
        return [
            'handled' => false,
            'requires_manual_review' => true,
            'status' => 'waiting_for_support',
            'priority' => 'normal',
            'customer_message' => __('lang.support_manual_review_customer'),
            'system_message' => null,
            'internal_note' => $reason,
            'meta' => ['reason' => $reason],
        ];
    }
}
