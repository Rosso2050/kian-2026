<?php

namespace App\Services;

use App\Entities\Order;
use App\Entities\QualityAssuranceRecord;
use App\Entities\QualityAssuranceQuestion;
use App\Entities\User;
use App\Entities\UserNode;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class QualityAssuranceService
{
    const STATUS_NEW = 'new';
    const STATUS_FOLLOWUP = 'followup';
    const STATUS_DONE = 'done';
    const STATUS_OLD = 'old';

    const ANSWER_TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    const ANSWER_TYPE_FREE_TEXT = 'free_text';

    const SHOW_ON_NEW = 'new';
    const SHOW_ON_FOLLOWUP = 'followup';

    public function cutoffDate()
    {
        return '2026-06-15';
    }

    public function eligiblePurchasesSubquery()
    {
        return DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('products.product_cat', 8)
            ->select([
                'orders.user_id',
                DB::raw('MIN(orders.id) as order_id'),
                DB::raw('MIN(orders.timestamp) as purchase_date'),
            ])
            ->groupBy('orders.user_id');
    }

    public function questionsQuery()
    {
        return QualityAssuranceQuestion::with('options')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function activeQuestions()
    {
        return $this->questionsQuery()
            ->where('is_active', 1)
            ->get();
    }

    public function activeQuestionsForStatus($status)
    {
        $questions = $this->activeQuestions();

        if (in_array($status, [self::STATUS_OLD, self::STATUS_DONE], true)) {
            return $questions;
        }

        $showOn = $status === self::STATUS_FOLLOWUP ? self::SHOW_ON_FOLLOWUP : self::SHOW_ON_NEW;

        return $questions->filter(function ($question) use ($showOn) {
            return ($question->show_on ?: self::SHOW_ON_NEW) === $showOn;
        })->values();
    }

    public function unansweredQuestions($record, $questions)
    {
        if (!$record) {
            return $questions;
        }

        $answeredIds = $record->answers->pluck('question_id')->map(function ($id) {
            return (int)$id;
        })->toArray();

        return $questions->filter(function ($question) use ($answeredIds) {
            return !in_array((int)$question->id, $answeredIds, true);
        })->values();
    }

    public function recalculateClientScore(QualityAssuranceRecord $record)
    {
        $score = (float)$record->answers()->sum('score');
        $record->client_score = $score;

        return $score;
    }

    public function answerTypes()
    {
        return [
            self::ANSWER_TYPE_MULTIPLE_CHOICE => __('lang.qa_answer_type_multiple_choice'),
            self::ANSWER_TYPE_FREE_TEXT => __('lang.qa_answer_type_free_text'),
        ];
    }

    public function showOnOptions()
    {
        return [
            self::SHOW_ON_NEW => __('lang.qa_show_on_new'),
            self::SHOW_ON_FOLLOWUP => __('lang.qa_show_on_followup'),
        ];
    }

    public function allowsPartialAnswers($status)
    {
        return in_array($status, [self::STATUS_OLD, self::STATUS_DONE], true);
    }

    public function hasAnsweredAllQuestionsForShowOn(QualityAssuranceRecord $record, $showOn)
    {
        $questionIds = QualityAssuranceQuestion::where('is_active', 1)
            ->where('show_on', $showOn)
            ->pluck('id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->toArray();

        if (count($questionIds) === 0) {
            return true;
        }

        $record->loadMissing('answers');
        $answeredIds = $record->answers->pluck('question_id')->map(function ($id) {
            return (int) $id;
        })->toArray();

        foreach ($questionIds as $questionId) {
            if (!in_array($questionId, $answeredIds, true)) {
                return false;
            }
        }

        return true;
    }

    public function isNewPhaseComplete(QualityAssuranceRecord $record)
    {
        if (!$record->initial_voice_record || !$record->initial_call_date) {
            return false;
        }

        return $this->hasAnsweredAllQuestionsForShowOn($record, self::SHOW_ON_NEW);
    }

    public function isFollowupPhaseComplete(QualityAssuranceRecord $record)
    {
        if (!$this->isNewPhaseComplete($record)) {
            return false;
        }

        if (!$record->followup_voice_record || !$record->followup_call_date) {
            return false;
        }

        return $this->hasAnsweredAllQuestionsForShowOn($record, self::SHOW_ON_FOLLOWUP);
    }

    public function syncRecordStatus(QualityAssuranceRecord $record, $purchaseDate)
    {
        $record->status = $this->resolveStatus($purchaseDate, $record);
        $record->save();

        return $record->status;
    }

    public function customersQuery()
    {
        $cutoff = $this->cutoffDate();
        $statusSql = $this->computedStatusSql($cutoff);

        return User::query()
            ->joinSub($this->eligiblePurchasesSubquery(), 'eligible_purchases', function ($join) {
                $join->on('eligible_purchases.user_id', '=', 'users.id');
            })
            ->leftJoin('quality_assurance_records as qar', 'qar.user_id', '=', 'users.id')
            ->leftJoin('users as sponsors', 'sponsors.id', '=', 'users.referrer_id')
            ->where(function ($q) {
                $q->whereNull('users.block')->orWhere('users.block', '!=', 1);
            })
            ->select([
                'users.id',
                'users.fullname',
                'users.ref_id',
                'users.mobile',
                'users.referrer_id',
                'eligible_purchases.order_id',
                'eligible_purchases.purchase_date',
                'qar.id as qa_record_id',
                'qar.status as stored_status',
                'qar.initial_voice_record',
                'qar.initial_call_date',
                'qar.followup_voice_record',
                'qar.followup_call_date',
                'qar.client_score',
                'qar.created_at as qa_created_at',
                'qar.updated_at as qa_updated_at',
                'sponsors.fullname as sponsor_name',
                'sponsors.ref_id as sponsor_ref_id',
                DB::raw("({$statusSql}) as qa_status"),
                DB::raw('COALESCE(qar.client_score, 0) as client_score_value'),
            ]);
    }

    protected function computedStatusSql($cutoff)
    {
        $old = self::STATUS_OLD;
        $new = self::STATUS_NEW;
        $followup = self::STATUS_FOLLOWUP;
        $done = self::STATUS_DONE;

        $newQuestions = "(SELECT COUNT(*) FROM quality_assurance_questions WHERE is_active = 1 AND show_on = 'new')";
        $newAnswers = "(SELECT COUNT(DISTINCT qa_ans.question_id)
            FROM quality_assurance_answers qa_ans
            INNER JOIN quality_assurance_questions qa_q ON qa_q.id = qa_ans.question_id
            WHERE qa_ans.quality_assurance_record_id = qar.id
              AND qa_q.is_active = 1
              AND qa_q.show_on = 'new')";
        $followupQuestions = "(SELECT COUNT(*) FROM quality_assurance_questions WHERE is_active = 1 AND show_on = 'followup')";
        $followupAnswers = "(SELECT COUNT(DISTINCT qa_ans.question_id)
            FROM quality_assurance_answers qa_ans
            INNER JOIN quality_assurance_questions qa_q ON qa_q.id = qa_ans.question_id
            WHERE qa_ans.quality_assurance_record_id = qar.id
              AND qa_q.is_active = 1
              AND qa_q.show_on = 'followup')";

        $newPhaseComplete = "(
            qar.initial_voice_record IS NOT NULL
            AND qar.initial_call_date IS NOT NULL
            AND ({$newQuestions} = 0 OR {$newAnswers} >= {$newQuestions})
        )";
        $followupPhaseComplete = "(
            {$newPhaseComplete}
            AND qar.followup_voice_record IS NOT NULL
            AND qar.followup_call_date IS NOT NULL
            AND ({$followupQuestions} = 0 OR {$followupAnswers} >= {$followupQuestions})
        )";

        return "
            CASE
                WHEN DATE(eligible_purchases.purchase_date) < '{$cutoff}' THEN '{$old}'
                WHEN {$followupPhaseComplete} THEN '{$done}'
                WHEN {$newPhaseComplete} THEN '{$followup}'
                ELSE '{$new}'
            END
        ";
    }

    public function applyCustomerFilters($query, $request)
    {
        if ($request->filled('fullname')) {
            $query->where('users.fullname', 'like', '%' . trim($request->fullname) . '%');
        }

        if ($request->filled('ref_id')) {
            $query->where('users.ref_id', 'like', '%' . trim($request->ref_id) . '%');
        }

        if ($request->filled('mobile')) {
            $query->where('users.mobile', 'like', '%' . trim($request->mobile) . '%');
        }

        if ($request->filled('sponsor')) {
            $sponsor = trim($request->sponsor);
            $query->where(function ($q) use ($sponsor) {
                $q->where('sponsors.fullname', 'like', '%' . $sponsor . '%')
                    ->orWhere('sponsors.ref_id', 'like', '%' . $sponsor . '%');
            });
        }

        if ($request->filled('purchase_date_from')) {
            $query->whereDate('eligible_purchases.purchase_date', '>=', $request->purchase_date_from);
        }

        if ($request->filled('purchase_date_to')) {
            $query->whereDate('eligible_purchases.purchase_date', '<=', $request->purchase_date_to);
        }

        if ($request->filled('score_from')) {
            $query->whereRaw('COALESCE(qar.client_score, 0) >= ?', [(float)$request->score_from]);
        }

        if ($request->filled('score_to')) {
            $query->whereRaw('COALESCE(qar.client_score, 0) <= ?', [(float)$request->score_to]);
        }

        if ($request->filled('created_date_from')) {
            $query->whereDate('qar.created_at', '>=', $request->created_date_from);
        }

        if ($request->filled('created_date_to')) {
            $query->whereDate('qar.created_at', '<=', $request->created_date_to);
        }

        return $query;
    }

    public function applyStatusFilter($query, $status)
    {
        $cutoff = $this->cutoffDate();
        $statusSql = $this->computedStatusSql($cutoff);

        switch ($status) {
            case self::STATUS_OLD:
                $query->whereDate('eligible_purchases.purchase_date', '<', $cutoff);
                break;

            case self::STATUS_DONE:
            case self::STATUS_FOLLOWUP:
            case self::STATUS_NEW:
                $query->whereDate('eligible_purchases.purchase_date', '>=', $cutoff)
                    ->whereRaw("({$statusSql}) = ?", [$status]);
                break;
        }

        return $query;
    }

    public function findEligibleCustomer($userId)
    {
        return $this->customersQuery()
            ->where('users.id', (int)$userId)
            ->first();
    }

    public function ensureRecordForUser($userId, $orderId = null)
    {
        $record = QualityAssuranceRecord::firstOrNew([
            'user_id' => (int)$userId,
        ]);

        if (!$record->exists && $orderId) {
            $record->order_id = (int)$orderId;
            $record->status = $this->initialStatusFromPurchaseDate(null);
            $record->client_score = 0;
            $record->save();
        } elseif ($record->exists && $orderId && !$record->order_id) {
            $record->order_id = (int)$orderId;
            $record->save();
        }

        return $record;
    }

    public function initialStatusFromPurchaseDate($purchaseDate)
    {
        if ($purchaseDate && Carbon::parse($purchaseDate)->lt(Carbon::parse($this->cutoffDate()))) {
            return self::STATUS_OLD;
        }

        return self::STATUS_NEW;
    }

    public function resolveStatus($purchaseDate, QualityAssuranceRecord $record = null)
    {
        if ($purchaseDate && Carbon::parse($purchaseDate)->lt(Carbon::parse($this->cutoffDate()))) {
            return self::STATUS_OLD;
        }

        if (!$record) {
            return self::STATUS_NEW;
        }

        if ($this->isFollowupPhaseComplete($record)) {
            return self::STATUS_DONE;
        }

        if ($this->isNewPhaseComplete($record)) {
            return self::STATUS_FOLLOWUP;
        }

        return self::STATUS_NEW;
    }

    public function activeQuestionsCount()
    {
        return QualityAssuranceQuestion::where('is_active', 1)->count();
    }

    public function sponsorScoresQuery()
    {
        $eligibleSub = $this->eligiblePurchasesSubquery();

        return DB::table('tree as sponsor_tree')
            ->join('users as sponsors', 'sponsors.id', '=', 'sponsor_tree.uid')
            ->join('tree as customer_tree', function ($join) {
                $join->on('customer_tree.lft', '>=', 'sponsor_tree.lft')
                    ->on('customer_tree.rght', '<=', 'sponsor_tree.rght')
                    ->where('customer_tree.type', '=', 1);
            })
            ->joinSub($eligibleSub, 'eligible_purchases', function ($join) {
                $join->on('eligible_purchases.user_id', '=', 'customer_tree.uid');
            })
            ->leftJoin('quality_assurance_records as qar', 'qar.user_id', '=', 'customer_tree.uid')
            ->where('sponsor_tree.type', 1)
            ->whereRaw('customer_tree.uid <> sponsor_tree.uid')
            ->groupBy('sponsor_tree.uid', 'sponsors.fullname', 'sponsors.ref_id', 'sponsors.mobile')
            ->select([
                'sponsor_tree.uid as sponsor_user_id',
                'sponsors.fullname',
                'sponsors.ref_id',
                'sponsors.mobile',
                DB::raw('COUNT(DISTINCT customer_tree.uid) as customers_count'),
                DB::raw('ROUND(AVG(COALESCE(qar.client_score, 0)), 2) as sponsor_quality_score'),
            ]);
    }

    public function getUserQualityScore($userId)
    {
        $user = User::with('primaryNode')->find((int)$userId);
        if (!$user || !$user->primaryNode) {
            return 0.0;
        }

        $node = $user->primaryNode;
        $eligibleSub = $this->eligiblePurchasesSubquery();

        $score = DB::table('tree as customer_tree')
            ->joinSub($eligibleSub, 'eligible_purchases', function ($join) {
                $join->on('eligible_purchases.user_id', '=', 'customer_tree.uid');
            })
            ->leftJoin('quality_assurance_records as qar', 'qar.user_id', '=', 'customer_tree.uid')
            ->where('customer_tree.type', 1)
            ->whereBetween('customer_tree.lft', [$node->lft, $node->rght])
            ->where('customer_tree.uid', '!=', (int)$userId)
            ->selectRaw('ROUND(AVG(COALESCE(qar.client_score, 0)), 2) as avg_score')
            ->value('avg_score');

        return (float)($score ?: 0);
    }

    public function loadRecordWithRelations($userId)
    {
        return QualityAssuranceRecord::with([
            'answers.question.options',
            'answers.selectedOption',
            'answeredByAdmin',
            'initialUploadedByAdmin',
            'followupUploadedByAdmin',
            'order',
        ])->where('user_id', (int)$userId)->first();
    }

    public function userPurchaseOrder($userId)
    {
        $eligible = $this->findEligibleCustomer($userId);
        if (!$eligible || !$eligible->order_id) {
            return null;
        }

        return Order::with(['items.product', 'user.referrer'])
            ->find($eligible->order_id);
    }
}
