<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class RecordedCourseQuestion extends Model
{
    protected $fillable = ['recorded_course_id', 'title', 'is_active'];

    public function course() {
        return $this->belongsTo(RecordedCourse::class, 'recorded_course_id');
    }

    public function answers() {
        return $this->hasMany(RecordedCourseAnswer::class, 'question_id');
    }

    public function correct_answer() {
        return $this->hasOne(RecordedCourseAnswer::class, 'question_id')->where('is_correct', true);
    }
}
