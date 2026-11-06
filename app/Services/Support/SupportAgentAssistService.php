<?php

namespace App\Services\Support;

use App\Entities\Order;
use App\Entities\SupportMessage;
use App\Entities\SupportTicket;
use App\Entities\Transaction;
use App\Entities\User;
use Carbon\Carbon;

class SupportAgentAssistService
{
    public function __construct(
        protected SupportAutomationService $automationService,
        protected SupportKnowledgeBaseService $knowledgeBaseService
    ) {
    }

    public function build(SupportTicket $ticket): array
    {
        $ticket->loadMissing(['customer.team', 'department', 'subdepartment', 'week', 'messages']);

        $customerMessage = $ticket->messages
            ->where('type', 'customer')
            ->sortByDesc('id')
            ->first()
            ?: $ticket->messages->sortByDesc('id')->first();

        $analysis = [
            'handled' => false,
            'requires_manual_review' => true,
            'customer_message' => null,
            'internal_note' => null,
            'meta' => [],
        ];

        if ($customerMessage instanceof SupportMessage) {
            $analysis = $this->automationService->analyze($ticket, $customerMessage);
        }

        $classification = $this->knowledgeBaseService->classifyText((string) optional($customerMessage)->message);
        $customer = $ticket->customer;
        $facts = $this->accountFacts($ticket, $customer);
        $links = $this->investigationLinks($ticket, $customer, $facts);
        $nextSteps = $this->nextSteps($ticket, $analysis, $facts);
        $suggestedReply = $this->suggestedReply($ticket, $analysis, $facts);

        return [
            'intent' => optional($ticket->subdepartment)->displayName() ?: optional($ticket->department)->displayName(),
            'department' => optional($ticket->department)->displayName(),
            'subdepartment' => optional($ticket->subdepartment)->displayName(),
            'week' => $ticket->week ? (__('lang.support_week') . ' ' . $ticket->week->id) : null,
            'handled' => (bool) ($analysis['handled'] ?? false),
            'requires_manual_review' => (bool) ($analysis['requires_manual_review'] ?? true),
            'priority' => $analysis['priority'] ?? $ticket->priority,
            'classification_score' => $classification['score'] ?? 0,
            'suggested_reply' => $suggestedReply,
            'internal_note' => $analysis['internal_note'] ?? null,
            'facts' => $facts,
            'links' => $links,
            'next_steps' => $nextSteps,
            'meta' => $analysis['meta'] ?? [],
        ];
    }

    protected function accountFacts(SupportTicket $ticket, ?User $customer): array
    {
        if (!$customer) {
            return [];
        }

        $facts = [
            [
                'key' => 'money_balance',
                'label' => __('lang.support_money_balance'),
                'value' => number_format((float) $customer->balance('ec'), 2) . ' ' . __('lang.egp'),
            ],
            [
                'key' => 'purchase_balance',
                'label' => __('lang.support_purchase_balance'),
                'value' => number_format((float) purchaseCalc($customer, true)->sum('amount'), 2) . ' ' . __('lang.egp'),
            ],
            [
                'key' => 'package_status',
                'label' => __('lang.support_package_status'),
                'value' => optional($customer->primaryNode)->active ? __('lang.support_active') : __('lang.support_inactive'),
            ],
        ];

        $latestOrder = Order::query()
            ->where('user_id', $customer->id)
            ->orderByDesc('id')
            ->first();

        if ($latestOrder) {
            $facts[] = [
                'key' => 'latest_order',
                'label' => __('lang.support_latest_order'),
                'value' => __('lang.support_order_status', ['id' => $latestOrder->id, 'status' => $latestOrder->status]),
            ];
        }

        if ($ticket->week && $ticket->week->start_date && $ticket->week->end_date) {
            $weekStart = Carbon::parse($ticket->week->start_date)->startOfDay();
            $weekEnd = Carbon::parse($ticket->week->end_date)->endOfDay();
            $binary = (float) Transaction::query()
                ->where('toId', $customer->id)
                ->where('type', 5)
                ->whereBetween('timestamp', [$weekStart, $weekEnd])
                ->sum('cashAmount');
            $direct = (float) Transaction::query()
                ->where('toId', $customer->id)
                ->whereIn('type', [7, 8, 22])
                ->whereBetween('timestamp', [$weekStart, $weekEnd])
                ->sum('cashAmount');

            $facts[] = [
                'key' => 'binary_commission',
                'label' => __('lang.support_binary_commission_week'),
                'value' => number_format($binary, 2) . ' ' . __('lang.egp'),
            ];
            $facts[] = [
                'key' => 'direct_commission',
                'label' => __('lang.support_direct_commission_week'),
                'value' => number_format($direct, 2) . ' ' . __('lang.egp'),
            ];
        }

        return $facts;
    }

    protected function investigationLinks(SupportTicket $ticket, ?User $customer, array $facts): array
    {
        $links = [];
        $departmentSlug = optional($ticket->department)->slug;
        $subSlug = optional($ticket->subdepartment)->slug;

        if ($customer) {
            $links[] = $this->link(__('lang.support_link_customer_file'), route('users_admin.show', $customer->ref_id), __('lang.support_link_customer_file_hint'));
            $links[] = $this->link(__('lang.support_link_edit_profile'), route('users_admin.profile', $customer->id), __('lang.support_link_edit_profile_hint'));
            $links[] = $this->link(__('lang.support_link_directs'), route('users_admin.referrals', $customer->id), __('lang.support_link_directs_hint'));
        }

        $links[] = $this->link(__('lang.support_link_customer_orders'), $this->namedRoute('shop.orders.search', ['status' => 0, 'ref_id' => optional($customer)->ref_id]), __('lang.support_link_customer_orders_hint'));
        $links[] = $this->link(__('lang.support_link_transfers'), $this->namedRoute('admin.transfers.index', ['to_id' => optional($customer)->id]), __('lang.support_link_transfers_hint'));
        $links[] = $this->link(__('lang.support_link_deposits'), $this->namedRoute('admin.deposits'), __('lang.support_link_deposits_hint'));
        $links[] = $this->link(__('lang.support_link_withdrawals'), $this->namedRoute('admin.withdraws'), __('lang.support_link_withdrawals_hint'));
        $links[] = $this->link(__('lang.support_link_fawaterk'), $this->namedRoute('admin.fawaterk.index', ['user' => optional($customer)->ref_id]), __('lang.support_link_fawaterk_hint'));
        $links[] = $this->link(__('lang.support_link_checks'), $this->namedRoute('super_admin.checks.index'), __('lang.support_link_checks_hint'));

        $latestOrderId = $this->latestOrderId($facts, $customer);
        if ($latestOrderId) {
            $links[] = $this->link(__('lang.support_link_latest_order'), $this->namedRoute('shop.orders.show', ['order_id' => $latestOrderId]), __('lang.support_link_latest_order_hint'));
        }

        if (in_array($subSlug, ['deposit', 'money-balance', 'available-balance'], true) || $departmentSlug === 'account-balance') {
            $links[] = $this->link(__('lang.support_link_money_transfers'), $this->namedRoute('admin.transfers.index', ['to_id' => optional($customer)->id]), __('lang.support_link_money_transfers_hint'));
        }

        if ($departmentSlug === 'commissions' && $customer) {
            $links[] = $this->link(__('lang.support_link_activate_package'), $this->namedRoute('users_admin.activate.draw', ['id' => $customer->id]), __('lang.support_link_activate_package_hint'));
        }

        return array_values(array_filter($links, function ($link) {
            return !empty($link['url']);
        }));
    }

    protected function nextSteps(SupportTicket $ticket, array $analysis, array $facts): array
    {
        $requiresReview = (bool) ($analysis['requires_manual_review'] ?? true);
        $departmentSlug = optional($ticket->department)->slug;
        $subSlug = optional($ticket->subdepartment)->slug;
        $steps = [];

        if (!$requiresReview && !empty($analysis['customer_message'])) {
            $steps[] = __('lang.support_step_ready');
            $steps[] = __('lang.support_step_ask_close');
            return $steps;
        }

        $steps[] = __('lang.support_step_open_links');

        if ($departmentSlug === 'account-balance') {
            $steps[] = __('lang.support_step_compare_balances');
            $steps[] = __('lang.support_step_balance_match');
            $steps[] = __('lang.support_step_balance_mismatch');
        } elseif ($departmentSlug === 'commissions') {
            $steps[] = __('lang.support_step_review_week');
            $steps[] = __('lang.support_step_commission_match');
            $steps[] = __('lang.support_step_commission_mismatch');
        } elseif ($departmentSlug === 'packages') {
            $steps[] = __('lang.support_step_open_order');
            $steps[] = __('lang.support_step_package_ok');
            $steps[] = __('lang.support_step_package_fail');
        } elseif ($departmentSlug === 'payments') {
            $steps[] = __('lang.support_step_review_payments');
            $steps[] = __('lang.support_step_payment_found');
            $steps[] = __('lang.support_step_payment_missing');
        } else {
            $steps[] = __('lang.support_step_need_more_data');
            $steps[] = __('lang.support_step_keep_escalating');
        }

        if ($subSlug === 'withdrawal') {
            $steps[] = __('lang.support_step_review_withdrawal');
        }

        return $steps;
    }

    protected function suggestedReply(SupportTicket $ticket, array $analysis, array $facts): string
    {
        if (!empty($analysis['customer_message']) && empty($analysis['requires_manual_review'])) {
            $reply = trim((string) $analysis['customer_message']);
            if (!empty($analysis['system_message'])) {
                $reply .= "\n\n" . $analysis['system_message'];
            }
            return $reply;
        }

        $topic = optional($ticket->subdepartment)->displayName() ?: optional($ticket->department)->displayName() ?: __('lang.support_your_request');
        $week = $ticket->week ? __('lang.support_for_week', ['id' => $ticket->week->id]) : '';
        $balance = collect($facts)->firstWhere('key', 'money_balance')['value'] ?? null;
        $purchase = collect($facts)->firstWhere('key', 'purchase_balance')['value'] ?? null;

        $lines = [
            __('lang.support_received_reviewed'),
            __('lang.support_request_topic', ['topic' => $topic, 'week' => $week]),
        ];

        if ($balance) {
            $lines[] = __('lang.support_current_money_balance', ['amount' => $balance]);
        }
        if ($purchase) {
            $lines[] = __('lang.support_current_purchase_balance', ['amount' => $purchase]);
        }

        if (!empty($analysis['requires_manual_review'])) {
            $lines[] = __('lang.support_review_in_progress');
            $lines[] = __('lang.support_attach_receipt');
        } else {
            $lines[] = __('lang.support_send_more_details');
        }

        $lines[] = __('lang.support_follow_up');

        return implode("\n", $lines);
    }

    protected function link(string $label, $url, string $hint): array
    {
        return [
            'label' => $label,
            'url' => $url,
            'hint' => $hint,
        ];
    }

    protected function namedRoute(string $name, array $params = [])
    {
        try {
            return empty($params) ? route($name) : route($name, $params);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function latestOrderId(array $facts, ?User $customer): ?int
    {
        if (!$customer) {
            return null;
        }

        $order = Order::query()->where('user_id', $customer->id)->orderByDesc('id')->first();

        return $order ? (int) $order->id : null;
    }
}
