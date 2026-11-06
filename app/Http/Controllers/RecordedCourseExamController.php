<?php

namespace App\Http\Controllers;

use App\Entities\RecordedCourse;
use App\Entities\RecordedCourseQuestion;
use App\Entities\RecordedCourseAnswer;
use App\Entities\UserRecordedCourseExam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecordedCourseExamController extends Controller
{
    public function index($id)
    {
        $course = RecordedCourse::with(['questions.answers'])->findOrFail($id);
        return view('system.recorded_courses.exam.index', compact('course'));
    }

    public function updateSettings(Request $request, $id)
    {
        $course = RecordedCourse::findOrFail($id);
        $this->validate($request, [
            'exam_duration_minutes' => 'required|integer|min:1',
            'exam_questions_count' => 'required|integer|min:1',
        ]);
        
        $course->update([
            'exam_duration_minutes' => $request->exam_duration_minutes,
            'exam_questions_count' => $request->exam_questions_count,
        ]);

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function storeQuestion(Request $request, $id)
    {
        $course = RecordedCourse::findOrFail($id);
        $this->validate($request, [
            'title' => 'required|string',
            'answers' => 'required|array|min:2',
            'answers.*.title' => 'required|string',
            'correct_answer_index' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $question = RecordedCourseQuestion::create([
                'recorded_course_id' => $course->id,
                'title' => $request->title,
                'is_active' => 1
            ]);

            foreach ($request->answers as $index => $ans) {
                RecordedCourseAnswer::create([
                    'question_id' => $question->id,
                    'title' => $ans['title'],
                    'is_correct' => ($index == $request->correct_answer_index)
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function deleteQuestion(Request $request, $id)
    {
        $question = RecordedCourseQuestion::findOrFail($request->question_id);
        if ($question->recorded_course_id != $id) {
            abort(403);
        }
        $question->delete();
        return back()->with('success', __('lang.deleted_successfully'));
    }

    public function updateQuestion(Request $request, $id)
    {
        $course = RecordedCourse::findOrFail($id);
        $this->validate($request, [
            'question_id' => 'required|exists:recorded_course_questions,id',
            'title' => 'required|string',
            'answers' => 'required|array|min:2',
            'correct_answer_id' => 'required|exists:recorded_course_answers,id',
        ]);

        $question = RecordedCourseQuestion::findOrFail($request->question_id);
        if ($question->recorded_course_id != $id) {
            abort(403);
        }

        DB::beginTransaction();
        try {
            $question->update([
                'title' => $request->title,
                'is_active' => $request->has('is_active') ? 1 : 0
            ]);

            foreach ($request->answers as $ansId => $title) {
                $answer = RecordedCourseAnswer::where('question_id', $question->id)->where('id', $ansId)->first();
                if ($answer) {
                    $answer->update([
                        'title' => $title,
                        'is_correct' => ($ansId == $request->correct_answer_id)
                    ]);
                }
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function reports(Request $request, $id)
    {
        $course = RecordedCourse::findOrFail($id);
        $query = UserRecordedCourseExam::where('recorded_course_id', $id)->with('user');

        if ($request->filled('user_name')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user_name . '%')
                  ->orWhere('fullname', 'like', '%' . $request->user_name . '%')
                  ->orWhere('mobile', 'like', '%' . $request->user_name . '%');
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('min_score')) {
            $query->where('score', '>=', $request->min_score);
        }

        if ($request->filled('max_score')) {
            $query->where('score', '<=', $request->max_score);
        }

        $exams = $query->orderBy('created_at', 'desc')->paginate(20);
            
        return view('system.recorded_courses.exam.reports', compact('course', 'exams'));
    }

    public function preview($id)
    {
        $course = RecordedCourse::findOrFail($id);
        
        $query = $course->questions()->where('is_active', 1)->with('answers')->inRandomOrder();
        
        if ($course->exam_questions_count > 0) {
            $query->limit($course->exam_questions_count);
        }
        
        $questions = $query->get();
        
        return view('system.recorded_courses.exam.preview', compact('course', 'questions'));
    }

    public function reportDetails($id, $examId)
    {
        $course = RecordedCourse::findOrFail($id);
        $exam = UserRecordedCourseExam::with(['user', 'details.question.answers', 'details.answer'])->findOrFail($examId);
        
        if ($exam->recorded_course_id != $id) {
            abort(403);
        }

        return view('system.recorded_courses.exam.report_details', compact('course', 'exam'));
    }
}
