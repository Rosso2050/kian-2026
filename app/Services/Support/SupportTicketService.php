<?php

namespace App\Services\Support;

use App\Entities\SupportMessage;
use App\Entities\SupportMessageAttachment;
use App\Entities\SupportSetting;
use App\Entities\SupportTicket;
use App\Entities\SupportTicketLog;
use App\Entities\SupportTicketRating;
use App\Entities\User;
use App\Entities\Week;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SupportTicketService
{
    public function __construct(
        protected SupportIntentService $intentService,
        protected SupportAutomationService $automationService,
        protected SupportAttachmentService $attachmentService,
        protected SupportNotificationService $notificationService
    ) {
    }

    public function createTicket(User $customer, array $data, array $files = []): SupportTicket
    {
        return DB::transaction(function () use ($customer, $data, $files) {
            $ticket = new SupportTicket();
            $ticket->fill([
                'user_id' => $customer->id,
                'legacy_question_id' => null,
                'support_department_id' => $data['support_department_id'],
                'support_subdepartment_id' => $data['support_subdepartment_id'] ?? null,
                'week_id' => $data['week_id'] ?? null,
                'subject' => !empty($data['subject']) ? $data['subject'] : $this->intentService->defaultSubject($data['department'], $data['subdepartment'] ?? null),
                'status' => 'new',
                'priority' => $data['priority'] ?? SupportSetting::current()->default_priority,
                'assigned_admin_id' => $data['assigned_admin_id'] ?? null,
                'is_legacy' => 0,
                'auto_response_enabled' => (int) ($data['department']->automatic_response_enabled ?? 1),
                'requires_manual_review' => 0,
                'auto_resolution' => 1,
                'last_message_at' => now(),
            ]);
            $ticket->save();
            $ticket->ticket_no = sprintf('CS-%06d', $ticket->id);
            $ticket->save();

            $message = $this->createMessage($ticket, [
                'sender_user_id' => $customer->id,
                'type' => 'customer',
                'message' => $data['message'],
            ], $files);

            $ticket->status = 'new';
            $ticket->last_message_at = now();
            $this->queueBackgroundProcessing($ticket, $message);
            $this->log($ticket, 'ticket_created', ['status' => $ticket->status]);

            return $ticket->fresh(['customer', 'department', 'subdepartment', 'week', 'messages.attachments', 'rating']);
        });
    }

    public function replyAsCustomer(SupportTicket $ticket, User $customer, string $message, array $files = []): SupportMessage
    {
        return DB::transaction(function () use ($ticket, $customer, $message, $files) {
            $ticket->loadMissing('customer');
            $this->assertCustomerAccess($ticket, $customer);

            $ticket->status = 'open';
            if ($ticket->requires_manual_review) {
                $ticket->status = 'waiting_for_support';
            }
            $ticket->last_message_at = now();
            $ticket->save();

            $supportMessage = $this->createMessage($ticket, [
                'sender_user_id' => $customer->id,
                'type' => 'customer',
                'message' => $message,
            ], $files);

            $this->queueBackgroundProcessing($ticket, $supportMessage);
            $this->log($ticket, 'customer_replied', ['message_id' => $supportMessage->id]);

            return $supportMessage;
        });
    }

    public function replyAsAdmin(SupportTicket $ticket, User $admin, string $message, array $files = [], bool $internal = false): SupportMessage
    {
        return DB::transaction(function () use ($ticket, $admin, $message, $files, $internal) {
            $ticket->last_message_at = now();
            if (!$internal) {
                $ticket->status = 'waiting_for_customer';
                $ticket->assigned_admin_id = $ticket->assigned_admin_id ?: $admin->id;
            }
            $ticket->save();

            $supportMessage = $this->createMessage($ticket, [
                'sender_admin_id' => $admin->id,
                'type' => $internal ? 'internal' : 'admin',
                'is_internal' => $internal ? 1 : 0,
                'message' => $message,
            ], $files);

            $this->log($ticket, $internal ? 'internal_note_added' : 'admin_replied', ['message_id' => $supportMessage->id]);

            if (!$internal) {
                $this->notificationService->notifyCustomerTicketUpdated(
                    $ticket,
                    "لديك رد جديد من خدمة العملاء على الطلب {$ticket->ticket_no}."
                );
            }

            return $supportMessage;
        });
    }

    public function updateStatus(SupportTicket $ticket, User $actor, string $status, ?string $resolutionNote = null): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $actor, $status, $resolutionNote) {
            $ticket->status = $status;

            if ($status === 'resolved') {
                $ticket->resolved_at = now();
            }

            if ($status === 'closed') {
                $ticket->closed_at = now();
                if ($resolutionNote) {
                    $ticket->resolution_note = $resolutionNote;
                    $this->createMessage($ticket, [
                        'sender_admin_id' => $actor->id,
                        'type' => 'system',
                        'message' => $resolutionNote,
                    ]);
                }
            }

            $ticket->save();
            $this->log($ticket, 'status_changed', ['status' => $status, 'by' => $actor->id]);

            return $ticket->fresh();
        });
    }

    public function assignAdmin(SupportTicket $ticket, User $actor, User $admin): SupportTicket
    {
        $ticket->assigned_admin_id = $admin->id;
        $ticket->save();
        $this->log($ticket, 'assigned_admin', ['admin_id' => $admin->id, 'by' => $actor->id]);
        $this->notificationService->notifyAdminTicketUpdated(
            $ticket,
            "تم إسناد الطلب {$ticket->ticket_no} إلى {$admin->fullname}."
        );

        return $ticket->fresh();
    }

    public function rateTicket(SupportTicket $ticket, User $customer, int $rating, ?string $comment = null): SupportTicketRating
    {
        $this->assertCustomerAccess($ticket, $customer);

        if ($ticket->rating) {
            return $ticket->rating;
        }

        $ratingModel = SupportTicketRating::query()->firstOrCreate(
            ['support_ticket_id' => $ticket->id],
            [
                'user_id' => $customer->id,
                'rating' => max(1, min(5, $rating)),
                'comment' => $comment,
                'rated_at' => now(),
            ]
        );

        $ticket->rated_at = now();
        $ticket->save();
        $this->log($ticket, 'rating_submitted', ['rating' => $ratingModel->rating]);

        return $ratingModel;
    }

    public function createMessage(SupportTicket $ticket, array $data, array $files = []): SupportMessage
    {
        $message = SupportMessage::query()->create([
            'support_ticket_id' => $ticket->id,
            'sender_user_id' => $data['sender_user_id'] ?? null,
            'sender_admin_id' => $data['sender_admin_id'] ?? null,
            'type' => $data['type'] ?? 'customer',
            'is_internal' => (int) ($data['is_internal'] ?? 0),
            'message' => $data['message'],
            'legacy_question_id' => $data['legacy_question_id'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $meta = $this->attachmentService->storeImage($file);
            SupportMessageAttachment::query()->create(array_merge([
                'support_message_id' => $message->id,
            ], $meta));
        }

        $ticket->last_message_at = now();
        $ticket->save();

        return $message->fresh(['attachments']);
    }

    public function processPendingAutoResponses(int $limit = 20): int
    {
        $tickets = SupportTicket::query()
            ->where('auto_response_pending', 1)
            ->whereNotIn('status', ['closed'])
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $processed = 0;

        foreach ($tickets as $ticket) {
            try {
                $this->processQueuedTicket($ticket);
                $processed++;
            } catch (\Throwable $e) {
                SupportTicket::query()->where('id', $ticket->id)->update([
                    'auto_response_pending' => 0,
                    'requires_manual_review' => 1,
                    'status' => 'waiting_for_support',
                    'auto_response_processed_at' => now(),
                ]);
                $this->log($ticket, 'auto_response_failed', ['error' => $e->getMessage()]);
            }
        }

        return $processed;
    }

    protected function queueBackgroundProcessing(SupportTicket $ticket, SupportMessage $message): void
    {
        $ticket->auto_response_pending = 1;
        $ticket->auto_response_message_id = $message->id;
        $ticket->save();
    }

    protected function processQueuedTicket(SupportTicket $ticket): void
    {
        DB::transaction(function () use ($ticket) {
            $locked = SupportTicket::query()->lockForUpdate()->find($ticket->id);
            if (!$locked || !$locked->auto_response_pending) {
                return;
            }

            $locked->loadMissing(['customer', 'department', 'subdepartment', 'week', 'assignedAdmin']);

            $message = $locked->auto_response_message_id
                ? SupportMessage::query()->find($locked->auto_response_message_id)
                : $locked->messages()->where('type', 'customer')->orderByDesc('id')->first();

            $alreadyHandled = $message && $locked->messages()
                ->where('id', '>', $message->id)
                ->where('is_internal', 0)
                ->whereIn('type', ['admin', 'automated'])
                ->exists();

            $isNewTicket = $locked->messages()->where('type', 'customer')->count() <= 1
                && !$locked->messages()->whereIn('type', ['admin', 'automated'])->exists();

            if ($message && $locked->auto_response_enabled && !$alreadyHandled) {
                $this->applyAutomationResult($locked, $this->automationService->analyze($locked, $message));
            } elseif (!$alreadyHandled && in_array($locked->status, ['new', 'open'], true)) {
                $locked->status = 'waiting_for_support';
                $locked->requires_manual_review = true;
            }

            $locked->auto_response_pending = 0;
            $locked->auto_response_processed_at = now();
            $locked->save();

            $this->log($locked, 'auto_response_processed', [
                'message_id' => optional($message)->id,
                'status' => $locked->status,
            ]);

            $notifyMessage = $isNewTicket
                ? "يوجد طلب دعم جديد {$locked->ticket_no} من " . optional($locked->customer)->fullname . "."
                : "يوجد رد جديد من العميل على الطلب {$locked->ticket_no}.";

            $this->notificationService->notifyAdminTicketUpdated($locked, $notifyMessage);
        });
    }

    protected function applyAutomationResult(SupportTicket $ticket, array $analysis): void
    {
        $ticket->status = $analysis['status'] ?? 'waiting_for_support';
        $ticket->priority = $analysis['priority'] ?? $ticket->priority;
        $ticket->requires_manual_review = (bool) ($analysis['requires_manual_review'] ?? false);
        $ticket->auto_resolution = !($analysis['requires_manual_review'] ?? false);
        $ticket->last_message_at = now();
        $ticket->save();

        if (!empty($analysis['customer_message'])) {
            $this->createMessage($ticket, [
                'sender_admin_id' => null,
                'type' => 'automated',
                'message' => $analysis['customer_message'],
                'metadata' => $analysis['meta'] ?? [],
            ]);
            $this->notificationService->notifyCustomerTicketUpdated(
                $ticket,
                "لديك رد جديد من خدمة العملاء على الطلب {$ticket->ticket_no}."
            );
        }

        if (!empty($analysis['internal_note'])) {
            $this->createMessage($ticket, [
                'sender_admin_id' => null,
                'type' => 'internal',
                'is_internal' => 1,
                'message' => $analysis['internal_note'],
                'metadata' => $analysis['meta'] ?? [],
            ]);
        }

        if (!empty($analysis['system_message'])) {
            $this->createMessage($ticket, [
                'sender_admin_id' => null,
                'type' => 'system',
                'message' => $analysis['system_message'],
                'metadata' => $analysis['meta'] ?? [],
            ]);
        }
    }

    public function legacyTicketFromQuestion($question): SupportTicket
    {
        $ticket = SupportTicket::query()->firstOrCreate(
            ['legacy_question_id' => $question->id],
            [
                'ticket_no' => 'LEGACY-' . $question->id,
                'user_id' => $question->user_id ?: 0,
                'legacy_question_id' => $question->id,
                'support_department_id' => 1,
                'support_subdepartment_id' => null,
                'subject' => 'Legacy Support Conversation',
                'status' => 'closed',
                'priority' => 'normal',
                'is_legacy' => 1,
                'auto_response_enabled' => 0,
                'requires_manual_review' => 1,
                'auto_resolution' => 0,
            ]
        );

        if (!$ticket->ticket_no || Str::startsWith($ticket->ticket_no, 'LEGACY-')) {
            $ticket->ticket_no = 'LEGACY-' . $question->id;
            $ticket->save();
        }

        return $ticket;
    }

    protected function assertCustomerAccess(SupportTicket $ticket, User $customer): void
    {
        if ((int) $ticket->user_id !== (int) $customer->id) {
            abort(403);
        }
    }

    protected function log(SupportTicket $ticket, string $action, array $meta = []): void
    {
        SupportTicketLog::query()->create([
            'support_ticket_id' => $ticket->id,
            'actor_user_id' => auth()->id(),
            'action' => $action,
            'meta' => $meta,
        ]);
    }
}
