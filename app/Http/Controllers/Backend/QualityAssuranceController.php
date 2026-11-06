<?php

namespace App\Http\Controllers\Backend;

use App\Entities\QualityAssuranceAnswer;
use App\Entities\QualityAssuranceQuestion;
use App\Entities\QualityAssuranceQuestionOption;
use App\Entities\QualityAssuranceRecord;
use App\Entities\User;
use App\Http\Controllers\Controller;
use App\Services\QualityAssuranceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class QualityAssuranceController extends Controller
{
    protected $service;

    public function __construct(QualityAssuranceService $service)
    {
        $this->service = $service;
        $this->middleware('can:ضمان الجودة')->only([
            'index',
            'show',
            'uploadRecording',
            'saveEvaluation',
            'saveNote',
            'settingsIndex',
            'settingsStore',
            'settingsEdit',
            'settingsUpdate',
            'settingsToggle',
            'settingsDestroy',
            'reports',
        ]);
    }

    public function index(Request $request, $status = QualityAssuranceService::STATUS_NEW)
    {
        $status = $this->normalizeStatus($status);

        $query = $this->service->customersQuery();
        $this->service->applyCustomerFilters($query, $request);
        $this->service->applyStatusFilter($query, $status);

        $customers = $query
            ->orderBy('eligible_purchases.purchase_date', 'desc')
            ->paginate(50)
            ->appends($request->query());

        return view('system.quality_assurance.index', [
            'customers' => $customers,
            'status' => $status,
            'statuses' => $this->statuses(),
            'cutoffDate' => $this->service->cutoffDate(),
        ]);
    }

    public function show($userId)
    {
        $customer = $this->service->findEligibleCustomer($userId);
        abort_if(!$customer, 404);

        $user = User::with('referrer')->findOrFail((int)$userId);
        $record = $this->service->loadRecordWithRelations($userId);
        $order = $this->service->userPurchaseOrder($userId);
        $status = $this->service->resolveStatus($customer->purchase_date, $record);
        $allQuestions = $this->service->activeQuestionsForStatus($status);
        $allowsPartial = $this->service->allowsPartialAnswers($status);
        $formQuestions = $allowsPartial
            ? $this->service->unansweredQuestions($record, $allQuestions)
            : $allQuestions;
        $selectedAnswers = [];
        $freeTextAnswers = [];

        if ($record) {
            foreach ($record->answers as $answer) {
                if ($answer->selected_option_id) {
                    $selectedAnswers[$answer->question_id] = (int)$answer->selected_option_id;
                }
                if ($answer->answer_text !== null && $answer->answer_text !== '') {
                    $freeTextAnswers[$answer->question_id] = [
                        'text' => $answer->answer_text,
                        'score' => (float)$answer->score,
                    ];
                }
            }
        }

        return view('system.quality_assurance.show', [
            'customer' => $customer,
            'user' => $user,
            'record' => $record,
            'order' => $order,
            'questions' => $formQuestions,
            'allQuestions' => $allQuestions,
            'selectedAnswers' => $selectedAnswers,
            'freeTextAnswers' => $freeTextAnswers,
            'status' => $status,
            'statuses' => $this->statuses(),
            'allowsPartial' => $allowsPartial,
            'showOnOptions' => $this->service->showOnOptions(),
            'sponsorQualityScore' => $user->referrer_id ? get_user_quality_score($user->referrer_id) : 0,
        ]);
    }

    public function uploadRecording(Request $request, $userId, $type)
    {
        $type = $this->normalizeRecordingType($type);

        $request->validate([
            'recording' => 'required|file|max:102400',
            'call_date' => 'required|date',
        ]);

        $customer = $this->service->findEligibleCustomer($userId);
        abort_if(!$customer, 404);

        $record = $this->service->ensureRecordForUser($userId, $customer->order_id);
        $user = User::findOrFail((int)$userId);

        if ($type === 'followup') {
            if (!$record->initial_voice_record || !$record->initial_call_date) {
                return back()->withErrors([__('lang.qa_followup_requires_initial')]);
            }
        }

        $file = $request->file('recording');
        $extension = $file->getClientOriginalExtension();
        $fileName = 'voice_' . $user->id . '_' . time() . '.' . $extension;
        $path = public_path('uploads/voice_recordings');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $fileName);

        if ($type === 'initial') {
            $this->deleteExistingFile($record->initial_voice_record);
            $record->initial_voice_record = $fileName;
            $record->initial_call_date = $request->call_date;
            $record->initial_uploaded_by_admin_id = Auth::id();
        } else {
            $this->deleteExistingFile($record->followup_voice_record);
            $record->followup_voice_record = $fileName;
            $record->followup_call_date = $request->call_date;
            $record->followup_uploaded_by_admin_id = Auth::id();
        }

        $record->save();

        $record = $this->service->loadRecordWithRelations($userId);
        $this->service->syncRecordStatus($record, $customer->purchase_date);

        return back()->with('flash_message', __('lang.qa_recording_saved'));
    }

    public function saveEvaluation(Request $request, $userId)
    {
        $customer = $this->service->findEligibleCustomer($userId);
        abort_if(!$customer, 404);

        $record = $this->service->ensureRecordForUser($userId, $customer->order_id);
        $status = $this->service->resolveStatus($customer->purchase_date, $record);
        $allowsPartial = $this->service->allowsPartialAnswers($status);
        $allQuestions = $this->service->activeQuestionsForStatus($status);
        $questions = $allowsPartial
            ? $this->service->unansweredQuestions($record, $allQuestions)
            : $allQuestions;

        if ($questions->count() === 0) {
            return back()->with('flash_message', __('lang.qa_evaluation_saved'));
        }

        $this->validateEvaluationPayload($request, $questions);

        $multipleChoiceQuestions = $questions->filter(function ($question) {
            return $question->isMultipleChoice();
        });
        $options = QualityAssuranceQuestionOption::whereIn('question_id', $multipleChoiceQuestions->pluck('id')->toArray())
            ->get()
            ->groupBy('question_id');

        foreach ($multipleChoiceQuestions as $question) {
            $selectedOptionId = (int)data_get($request->input('answers', []), $question->id);
            $selectedOption = optional($options->get($question->id))->firstWhere('id', $selectedOptionId);

            if (!$selectedOption) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'answers.' . $question->id => __('lang.error'),
                ]);
            }
        }

        DB::transaction(function () use ($record, $questions, $request, $options) {
            $questionIds = $questions->pluck('id')->toArray();

            QualityAssuranceAnswer::where('quality_assurance_record_id', $record->id)
                ->whereIn('question_id', $questionIds)
                ->delete();

            foreach ($questions as $question) {
                if ($question->isFreeText()) {
                    $answerText = trim((string)data_get($request->input('free_text_answers', []), $question->id . '.text', ''));
                    $answerScore = (float)data_get($request->input('free_text_answers', []), $question->id . '.score', 0);

                    QualityAssuranceAnswer::create([
                        'quality_assurance_record_id' => $record->id,
                        'question_id' => $question->id,
                        'selected_option_id' => null,
                        'answer_text' => $answerText,
                        'score' => $answerScore,
                    ]);
                    continue;
                }

                $selectedOptionId = (int)data_get($request->input('answers', []), $question->id);
                $selectedOption = optional($options->get($question->id))->firstWhere('id', $selectedOptionId);

                if (!$selectedOption) {
                    continue;
                }

                QualityAssuranceAnswer::create([
                    'quality_assurance_record_id' => $record->id,
                    'question_id' => $question->id,
                    'selected_option_id' => $selectedOption->id,
                    'answer_text' => null,
                    'score' => (float)$selectedOption->score,
                ]);
            }

            $record->load('answers');
            $this->service->recalculateClientScore($record);
            $record->answered_by_admin_id = Auth::id();
            $record->save();
        });

        $record = $this->service->loadRecordWithRelations($userId);
        $this->service->syncRecordStatus($record, $customer->purchase_date);

        return back()->with('flash_message', __('lang.qa_evaluation_saved'));
    }

    public function saveNote(Request $request, $userId)
    {
        $customer = $this->service->findEligibleCustomer($userId);
        abort_if(!$customer, 404);

        $request->validate([
            'note' => 'nullable|string|max:5000',
        ]);

        $record = $this->service->ensureRecordForUser($userId, $customer->order_id);
        $record->note = trim((string)$request->input('note', ''));
        $record->save();

        return back()->with('flash_message', __('lang.qa_note_saved'));
    }

    public function settingsIndex()
    {
        $questions = QualityAssuranceQuestion::with('options')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(30);

        return view('system.quality_assurance.settings.index', [
            'questions' => $questions,
            'answerTypes' => $this->service->answerTypes(),
            'showOnOptions' => $this->service->showOnOptions(),
        ]);
    }

    public function settingsStore(Request $request)
    {
        $payload = $this->validateQuestionPayload($request);

        DB::transaction(function () use ($payload) {
            $question = QualityAssuranceQuestion::create([
                'question_text' => $payload['question_text'],
                'answer_type' => $payload['answer_type'],
                'show_on' => $payload['show_on'],
                'max_score' => $payload['max_score'],
                'sort_order' => $payload['sort_order'],
                'is_active' => $payload['is_active'],
            ]);

            foreach ($payload['options'] as $option) {
                $question->options()->create($option);
            }
        });

        return redirect()->route('admin.qa.settings.index')->with('flash_message', __('lang.qa_question_saved'));
    }

    public function settingsEdit($id)
    {
        $question = QualityAssuranceQuestion::with('options')->findOrFail((int)$id);

        return view('system.quality_assurance.settings.edit', [
            'question' => $question,
            'answerTypes' => $this->service->answerTypes(),
            'showOnOptions' => $this->service->showOnOptions(),
        ]);
    }

    public function settingsUpdate(Request $request, $id)
    {
        $question = QualityAssuranceQuestion::with('options', 'answers')->findOrFail((int)$id);
        $payload = $this->validateQuestionPayload($request);

        DB::transaction(function () use ($question, $payload) {
            $question->update([
                'question_text' => $payload['question_text'],
                'answer_type' => $payload['answer_type'],
                'show_on' => $payload['show_on'],
                'max_score' => $payload['max_score'],
                'sort_order' => $payload['sort_order'],
                'is_active' => $payload['is_active'],
            ]);

            if ($payload['answer_type'] === QualityAssuranceService::ANSWER_TYPE_MULTIPLE_CHOICE) {
                $existingOptions = $question->options->keyBy('id');
                foreach ($payload['options'] as $option) {
                    if (!empty($option['id']) && $existingOptions->has($option['id'])) {
                        $existingOptions[$option['id']]->update([
                            'option_text' => $option['option_text'],
                            'score' => $option['score'],
                            'sort_order' => $option['sort_order'],
                        ]);
                        continue;
                    }

                    $question->options()->create([
                        'option_text' => $option['option_text'],
                        'score' => $option['score'],
                        'sort_order' => $option['sort_order'],
                    ]);
                }
            }
        });

        return redirect()->route('admin.qa.settings.index')->with('flash_message', __('lang.qa_question_saved'));
    }

    public function settingsToggle($id)
    {
        $question = QualityAssuranceQuestion::findOrFail((int)$id);
        $question->is_active = !$question->is_active;
        $question->save();

        return back()->with('flash_message', __('lang.qa_question_status_updated'));
    }

    public function settingsDestroy($id)
    {
        $question = QualityAssuranceQuestion::withCount('answers')->findOrFail((int)$id);

        if ($question->answers_count > 0) {
            return back()->withErrors([__('lang.qa_question_delete_blocked')]);
        }

        $question->options()->delete();
        $question->delete();

        return back()->with('flash_message', __('lang.qa_question_deleted'));
    }

    public function reports(Request $request)
    {
        $query = $this->service->sponsorScoresQuery();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('sponsors.fullname', 'like', '%' . $search . '%')
                    ->orWhere('sponsors.ref_id', 'like', '%' . $search . '%')
                    ->orWhere('sponsors.mobile', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('score_from')) {
            $query->havingRaw('ROUND(AVG(COALESCE(qar.client_score, 0)), 2) >= ?', [(float)$request->score_from]);
        }

        if ($request->filled('score_to')) {
            $query->havingRaw('ROUND(AVG(COALESCE(qar.client_score, 0)), 2) <= ?', [(float)$request->score_to]);
        }

        $rows = $query
            ->orderByDesc('sponsor_quality_score')
            ->paginate(50)
            ->appends($request->query());

        return view('system.quality_assurance.reports', compact('rows'));
    }

    protected function validateQuestionPayload(Request $request)
    {
        $answerType = $request->input('answer_type', QualityAssuranceService::ANSWER_TYPE_MULTIPLE_CHOICE);
        $showOn = $request->input('show_on', QualityAssuranceService::SHOW_ON_NEW);

        $request->validate([
            'question_text' => 'required|string',
            'answer_type' => 'required|in:' . QualityAssuranceService::ANSWER_TYPE_MULTIPLE_CHOICE . ',' . QualityAssuranceService::ANSWER_TYPE_FREE_TEXT,
            'show_on' => 'required|in:' . QualityAssuranceService::SHOW_ON_NEW . ',' . QualityAssuranceService::SHOW_ON_FOLLOWUP,
            'max_score' => 'nullable|numeric|min:0|max:10',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'options' => 'nullable|array|max:4',
            'options.*.id' => 'nullable|integer',
            'options.*.option_text' => 'nullable|string',
            'options.*.score' => 'nullable|numeric',
            'options.*.sort_order' => 'nullable|integer',
        ]);

        $options = [];
        if ($answerType === QualityAssuranceService::ANSWER_TYPE_MULTIPLE_CHOICE) {
            $options = collect($request->input('options', []))
                ->filter(function ($option) {
                    return trim((string)($option['option_text'] ?? '')) !== '';
                })
                ->take(4)
                ->values()
                ->map(function ($option, $index) {
                    return [
                        'id' => isset($option['id']) && $option['id'] !== '' ? (int)$option['id'] : null,
                        'option_text' => trim((string)$option['option_text']),
                        'score' => (float)($option['score'] ?? 0),
                        'sort_order' => isset($option['sort_order']) && $option['sort_order'] !== ''
                            ? (int)$option['sort_order']
                            : $index + 1,
                    ];
                })
                ->toArray();

            if (count($options) < 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'options' => __('lang.qa_options_required'),
                ]);
            }
        }

        if ($answerType === QualityAssuranceService::ANSWER_TYPE_FREE_TEXT && !$request->filled('max_score')) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'max_score' => __('lang.qa_max_score_required'),
            ]);
        }

        return [
            'question_text' => trim((string)$request->question_text),
            'answer_type' => $answerType,
            'show_on' => $showOn,
            'max_score' => $answerType === QualityAssuranceService::ANSWER_TYPE_FREE_TEXT
                ? (float)$request->max_score
                : null,
            'sort_order' => $request->filled('sort_order') ? (int)$request->sort_order : 0,
            'is_active' => (int)$request->input('is_active', 0),
            'options' => $options,
        ];
    }

    protected function validateEvaluationPayload(Request $request, $questions)
    {
        $rules = [];

        foreach ($questions as $question) {
            if ($question->isFreeText()) {
                $rules['free_text_answers.' . $question->id . '.text'] = 'required|string';
                $rules['free_text_answers.' . $question->id . '.score'] = 'required|numeric|min:0|max:' . (float)($question->max_score ?: 10);
                continue;
            }

            $rules['answers.' . $question->id] = 'required|integer|exists:quality_assurance_question_options,id';
        }

        $request->validate($rules);
    }

    protected function deleteExistingFile($fileName)
    {
        if (!$fileName) {
            return;
        }

        $path = public_path('uploads/voice_recordings/' . $fileName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    protected function normalizeRecordingType($type)
    {
        abort_unless(in_array($type, ['initial', 'followup']), 404);

        return $type;
    }

    protected function normalizeStatus($status)
    {
        if (!in_array($status, array_keys($this->statuses()))) {
            return QualityAssuranceService::STATUS_NEW;
        }

        return $status;
    }

    protected function statuses()
    {
        return [
            QualityAssuranceService::STATUS_NEW => __('lang.qa_new_customers'),
            QualityAssuranceService::STATUS_FOLLOWUP => __('lang.qa_follow_up'),
            QualityAssuranceService::STATUS_DONE => __('lang.qa_done'),
            QualityAssuranceService::STATUS_OLD => __('lang.qa_old_customers'),
        ];
    }
}
