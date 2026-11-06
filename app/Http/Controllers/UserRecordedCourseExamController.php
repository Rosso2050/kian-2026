<?php

namespace App\Http\Controllers;

use App\Entities\RecordedCourse;
use App\Entities\UserRecordedCourse;
use App\Entities\UserRecordedCourseExam;
use App\Entities\UserRecordedCourseExamAnswer;
use App\Entities\RecordedCourseQuestion;
use App\Entities\RecordedCourseAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserRecordedCourseExamController extends Controller
{
    public function show($id)
    {
        $user = Auth::user();
        
        // Check access
        $hasAccess = UserRecordedCourse::where('user_id', $user->id)
            ->where('recorded_course_id', $id)
            ->exists();

        if (!$hasAccess) {
            return redirect()->route('site.my_courses')->with('error', __('lang.you_do_not_have_access'));
        }

        $course = RecordedCourse::findOrFail($id);
        
        // Check if exam is configured
        if ($course->exam_questions_count == 0 || $course->exam_duration_minutes == 0) {
            return back()->with('error', __('lang.exam_not_ready'));
        }

        $attempts = UserRecordedCourseExam::where('user_id', $user->id)
            ->where('recorded_course_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('site.my_courses.exam.show', compact('course', 'attempts'));
    }

    public function start($id)
    {
        $user = Auth::user();
        $course = RecordedCourse::findOrFail($id);

        // Check access
        $hasAccess = UserRecordedCourse::where('user_id', $user->id)
            ->where('recorded_course_id', $id)
            ->exists();
        if (!$hasAccess) abort(403);

        $existingAttempts = UserRecordedCourseExam::where('user_id', $user->id)
            ->where('recorded_course_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($existingAttempts->count() >= 2) {
            return redirect()->route('site.my_courses.exam.show', $id)->with('error', __('lang.max_attempts_reached'));
        }

        // Check if there is an ongoing attempt
        $latestAttempt = $existingAttempts->first();
        if ($latestAttempt && !$latestAttempt->completed_at) {
             // Check if time expired
             $startTime = $latestAttempt->created_at;
             $duration = $course->exam_duration_minutes;
             if ($startTime->addMinutes($duration)->isPast()) {
                 // Auto submit/close
                 $latestAttempt->update(['completed_at' => now(), 'status' => 'expired']);
             } else {
                 // Resume
                 return redirect()->route('site.my_courses.exam.runner', [$id, $latestAttempt->id]);
             }
        }

        // Create new attempt
        $attemptNumber = $existingAttempts->count() + 1;
        
        // Question Selection Logic
        $allQuestionIds = $course->questions()->where('is_active', 1)->pluck('id')->toArray();
        $selectedQuestionIds = [];
        $neededCount = $course->exam_questions_count;

        if (count($allQuestionIds) < $neededCount) {
             // Not enough questions in pool
             $selectedQuestionIds = $allQuestionIds;
        } else {
            if ($attemptNumber > 1) {
                // Retake logic: avoid previous questions
                $prevQuestions = UserRecordedCourseExamAnswer::where('user_exam_id', $existingAttempts->first()->id)
                    ->pluck('question_id')
                    ->toArray();
                
                $unusedQuestions = array_diff($allQuestionIds, $prevQuestions);
                
                if (count($unusedQuestions) >= $neededCount) {
                    $selectedQuestionIds = array_rand(array_flip($unusedQuestions), $neededCount);
                    if (!is_array($selectedQuestionIds)) $selectedQuestionIds = [$selectedQuestionIds];
                } else {
                    // Take all unused
                    $selectedQuestionIds = $unusedQuestions;
                    // Fill remaining from used
                    $remainingNeeded = $neededCount - count($selectedQuestionIds);
                    $usedToPick = array_rand(array_flip($prevQuestions), $remainingNeeded);
                    if (!is_array($usedToPick)) $usedToPick = [$usedToPick];
                    $selectedQuestionIds = array_merge($selectedQuestionIds, $usedToPick);
                }
            } else {
                // First attempt: random
                $selectedQuestionIds = array_rand(array_flip($allQuestionIds), $neededCount);
                if (!is_array($selectedQuestionIds)) $selectedQuestionIds = [$selectedQuestionIds];
            }
        }

        shuffle($selectedQuestionIds);

        DB::beginTransaction();
        try {
            $exam = UserRecordedCourseExam::create([
                'user_id' => $user->id,
                'recorded_course_id' => $id,
                'attempt_number' => $attemptNumber,
                'started_at' => now(),
                'total_questions' => count($selectedQuestionIds),
                'status' => 'in_progress'
            ]);

            foreach ($selectedQuestionIds as $qId) {
                UserRecordedCourseExamAnswer::create([
                    'user_exam_id' => $exam->id,
                    'question_id' => $qId,
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error starting exam: ' . $e->getMessage());
        }

        return redirect()->route('site.my_courses.exam.runner', [$id, $exam->id]);
    }

    public function runner($id, $examId)
    {
        $user = Auth::user();
        $exam = UserRecordedCourseExam::with(['details.question.answers', 'course'])->findOrFail($examId);

        if ($exam->user_id != $user->id || $exam->recorded_course_id != $id) {
            abort(403);
        }

        if ($exam->completed_at) {
            return redirect()->route('site.my_courses.exam.result', [$id, $examId]);
        }

        // Check time
        $startTime = Carbon::parse($exam->created_at);
        $endTime = $startTime->copy()->addMinutes($exam->course->exam_duration_minutes);
        
        if (now()->greaterThan($endTime)) {
            // Time up
            return $this->autoSubmit($exam);
        }

        $remainingSeconds = now()->diffInSeconds($endTime, false);

        return view('site.my_courses.exam.runner', compact('exam', 'remainingSeconds'));
    }

    public function submit(Request $request, $id, $examId)
    {
        $user = Auth::user();
        $exam = UserRecordedCourseExam::findOrFail($examId);

        if ($exam->user_id != $user->id || $exam->completed_at) {
            abort(403);
        }

        $answers = $request->input('answers', []);
        $timeSpent = $request->input('time_spent', []);
        $score = 0;
        $correctCount = 0;

        // Iterate over all exam details (questions)
        foreach ($exam->details as $detail) {
            $questionId = $detail->question_id;
            $answerId = $answers[$questionId] ?? null;
            $seconds = $timeSpent[$questionId] ?? 0;
            
            $isCorrect = false;
            if ($answerId) {
                $correctAnswer = RecordedCourseAnswer::where('question_id', $questionId)
                    ->where('is_correct', 1)
                    ->first();
                
                $isCorrect = ($correctAnswer && $correctAnswer->id == $answerId);
            }
            
            $detail->update([
                'answer_id' => $answerId,
                'is_correct' => $isCorrect,
                'time_spent_seconds' => $seconds
            ]);

            if ($isCorrect) {
                $score++;
                $correctCount++;
            }
        }

        $exam->update([
            'completed_at' => now(),
            'score' => $score,
            'correct_answers_count' => $correctCount,
            'status' => 'completed'
        ]);

        return redirect()->route('site.my_courses.exam.result', [$id, $examId]);
    }

    private function autoSubmit($exam)
    {
        // Just mark as completed, score will be calculated based on what was saved (if we had auto-save)
        // Since we don't have ajax auto-save yet, this might result in 0 score if form wasn't posted.
        // But for "Time's up" logic usually the frontend posts the form.
        // If this is hit via GET (user refreshed after time), we should probably calculate score based on null answers (0).
        
        $exam->update([
            'completed_at' => now(),
            'status' => 'timeout'
        ]);
        
        return redirect()->route('site.my_courses.exam.result', [$exam->recorded_course_id, $exam->id]);
    }

    public function result($id, $examId)
    {
        $user = Auth::user();
        $exam = UserRecordedCourseExam::with(['course', 'details.question.answers', 'details.answer'])->findOrFail($examId);

        if ($exam->user_id != $user->id) {
            abort(403);
        }

        return view('site.my_courses.exam.result', compact('exam'));
    }

    public function logViolation(Request $request, $id)
    {
        $user = Auth::user();
        $attemptId = $request->input('attempt_id');
        $type = $request->input('type');
        
        $exam = UserRecordedCourseExam::find($attemptId);
        if (!$exam || $exam->user_id != $user->id) {
            return response()->json(['status' => 'error'], 403);
        }

        $logs = $exam->violations_log ?? [];
        $logs[] = [
            'type' => $type,
            'time' => now()->toDateTimeString()
        ];
        
        $exam->violations_log = $logs;
        $exam->save();
        
        return response()->json(['status' => 'success']);
    }
}
