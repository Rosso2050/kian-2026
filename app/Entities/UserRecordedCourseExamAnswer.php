<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserRecordedCourseExamAnswer extends Model
{
    protected $fillable = ['user_exam_id', 'question_id', 'answer_id', 'is_correct', 'time_spent_seconds'];

    public function exam() {
        return $this->belongsTo(UserRecordedCourseExam::class, 'user_exam_id');
    }

    public function question() {
        return $this->belongsTo(RecordedCourseQuestion::class, 'question_id');
    }

    public function answer() {
        return $this->belongsTo(RecordedCourseAnswer::class, 'answer_id');
    }
}
