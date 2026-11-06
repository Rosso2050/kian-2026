<?php

namespace App\Services\Support;

use App\Entities\Question;
use App\Entities\SupportDepartment;
use App\Entities\SupportMessage;
use App\Entities\SupportTicket;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SupportLegacySyncService
{
    public function importOpenQuestions(?int $userId = null, int $limit = 400): int
    {
        if (!Schema::hasTable('questions') || !Schema::hasTable('support_tickets')) {
            return 0;
        }

        $query = Question::query();

        if (Schema::hasColumn('questions', 'solved')) {
            $query->where(function ($q) {
                $q->where('solved', 0)->orWhereNull('solved');
            });
        } elseif (Schema::hasColumn('questions', 'answer')) {
            $query->whereNull('answer');
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $importedIds = SupportTicket::query()
            ->whereNotNull('legacy_question_id')
            ->pluck('legacy_question_id');

        if ($importedIds->isNotEmpty()) {
            $query->whereNotIn('id', $importedIds->all());
        }

        $questions = $query->orderBy('id')->limit($limit)->get();
        if ($questions->isEmpty()) {
            return 0;
        }

        $count = 0;
        foreach ($questions as $question) {
            $this->importQuestion($question);
            $count++;
        }

        return $count;
    }

    public function importQuestion(Question $question): SupportTicket
    {
        $existing = SupportTicket::query()->where('legacy_question_id', $question->id)->first();
        if ($existing) {
            return $existing;
        }

        $departmentId = $this->departmentIdForQuestion($question);
        $hasAnswer = Schema::hasColumn('questions', 'answer') && filled($question->answer);
        $assignedTo = Schema::hasColumn('questions', 'assigned_to') ? $question->assigned_to : null;
        $subject = $this->subjectForQuestion($question);

        $ticket = new SupportTicket();
        $ticket->fill([
            'ticket_no' => 'Q-' . str_pad((string) $question->id, 6, '0', STR_PAD_LEFT),
            'user_id' => (int) ($question->user_id ?: 0),
            'legacy_question_id' => $question->id,
            'support_department_id' => $departmentId,
            'support_subdepartment_id' => null,
            'week_id' => null,
            'subject' => $subject,
            'status' => $hasAnswer ? 'waiting_for_customer' : 'new',
            'priority' => 'normal',
            'assigned_admin_id' => $assignedTo ?: null,
            'is_legacy' => 1,
            'auto_response_enabled' => 0,
            'requires_manual_review' => 1,
            'auto_resolution' => 0,
            'last_message_at' => $question->updated_at ?: $question->created_at,
        ]);
        $ticket->created_at = $question->created_at;
        $ticket->updated_at = $question->updated_at ?: $question->created_at;
        $ticket->save();

        $this->createLegacyMessage($ticket, [
            'sender_user_id' => $question->user_id ?: null,
            'type' => 'customer',
            'message' => $this->questionBody($question),
            'legacy_question_id' => $question->id,
            'created_at' => $question->created_at,
        ]);

        if ($hasAnswer) {
            $this->createLegacyMessage($ticket, [
                'sender_admin_id' => Schema::hasColumn('questions', 'answer_by') ? $question->answer_by : null,
                'type' => 'admin',
                'message' => (string) $question->answer,
                'legacy_question_id' => $question->id,
                'created_at' => $question->answer_datetime ?: $question->updated_at ?: now(),
            ]);
        }

        return $ticket;
    }

    protected function createLegacyMessage(SupportTicket $ticket, array $data): SupportMessage
    {
        $message = new SupportMessage();
        $message->fill([
            'support_ticket_id' => $ticket->id,
            'sender_user_id' => $data['sender_user_id'] ?? null,
            'sender_admin_id' => $data['sender_admin_id'] ?? null,
            'type' => $data['type'] ?? 'customer',
            'is_internal' => 0,
            'message' => $data['message'] ?: '-',
            'legacy_question_id' => $data['legacy_question_id'] ?? null,
        ]);
        $message->created_at = $data['created_at'] ?? now();
        $message->updated_at = $data['created_at'] ?? now();
        $message->save();

        return $message;
    }

    protected function questionBody(Question $question): string
    {
        $parts = [];
        if (filled($question->message)) {
            $parts[] = (string) $question->message;
        }
        if (Schema::hasColumn('questions', 'other') && filled($question->other)) {
            $parts[] = (string) $question->other;
        }

        return trim(implode("\n", $parts)) ?: __('lang.support_legacy_empty_message');
    }

    protected function subjectForQuestion(Question $question): string
    {
        $category = null;
        if (Schema::hasColumn('questions', 'category_id') && $question->category_id !== null && $question->category_id !== '') {
            $category = QuestionCategories[$question->category_id] ?? $question->category_id;
        }

        $snippet = Str::limit(trim((string) $question->message), 60);

        if ($category && $snippet) {
            return $category . ' - ' . $snippet;
        }

        return $snippet ?: __('lang.support_legacy_subject', ['id' => $question->id]);
    }

    protected function departmentIdForQuestion(Question $question): int
    {
        $map = [
            'sales' => 'packages',
            'commissions' => 'commissions',
            'orders' => 'packages',
            'complaints' => 'technical-support',
            'other' => 'other',
            'courses' => 'other',
        ];

        $slug = 'other';
        if (Schema::hasColumn('questions', 'category_id')) {
            $key = $question->category_id;
            $category = QuestionCategories[$key] ?? $key;
            if (is_string($category) && isset($map[$category])) {
                $slug = $map[$category];
            }
        }

        $department = SupportDepartment::query()->where('slug', $slug)->first()
            ?: SupportDepartment::query()->orderBy('id')->first();

        return (int) ($department->id ?? 1);
    }
}
