<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class RecordedCourseAnswer extends Model
{
    protected $fillable = ['question_id', 'title', 'is_correct'];

    public function question() {
        return $this->belongsTo(RecordedCourseQuestion::class, 'question_id');
    }
}
