<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class RecordedCourseVideo extends Model
{
    protected $fillable = [
        'recorded_course_id',
        'title',
        'embed_iframe_code',
    ];

    public function course()
    {
        return $this->belongsTo(RecordedCourse::class, 'recorded_course_id');
    }
}

