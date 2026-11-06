<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class RecordedCourse extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'pdf_file',
        'pdf_title',
        'status',
        'has_live_sessions',
        'exam_duration_minutes',
        'exam_questions_count',
    ];

    public function videos()
    {
        return $this->hasMany(RecordedCourseVideo::class, 'recorded_course_id');
    }

    public function images()
    {
        return $this->hasMany(RecordedCourseImage::class, 'recorded_course_id');
    }

    public function questions()
    {
        return $this->hasMany(RecordedCourseQuestion::class, 'recorded_course_id');
    }

    public function user_exams()
    {
        return $this->hasMany(UserRecordedCourseExam::class, 'recorded_course_id');
    }

    public function users()
    {
        return $this->hasMany(UserRecordedCourse::class, 'recorded_course_id');
    }

    public function getPdfUrlAttribute()
    {
        return $this->pdf_file ? url('courses/pdf/' . $this->pdf_file) : null;
    }
}

