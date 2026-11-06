<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserRecordedCourseExam extends Model
{
    protected $fillable = [
        'user_id', 'recorded_course_id', 'attempt_number',
        'started_at', 'completed_at', 'score',
        'total_questions', 'correct_answers_count', 'status',
        'violations_log'
    ];

    protected $casts = [
        'violations_log' => 'array',
    ];

    protected $dates = ['started_at', 'completed_at'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function course() {
        return $this->belongsTo(RecordedCourse::class, 'recorded_course_id');
    }

    public function details() {
        return $this->hasMany(UserRecordedCourseExamAnswer::class, 'user_exam_id');
    }
}
