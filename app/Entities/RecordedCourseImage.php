<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class RecordedCourseImage extends Model
{
    protected $fillable = [
        'recorded_course_id',
        'image',
        'title',
    ];

    public function course()
    {
        return $this->belongsTo(RecordedCourse::class, 'recorded_course_id');
    }

    public function getImageUrlAttribute()
    {
        return url('courses/images/' . $this->image);
    }
}
