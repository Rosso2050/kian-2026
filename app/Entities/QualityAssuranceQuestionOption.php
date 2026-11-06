<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class QualityAssuranceQuestionOption extends Model
{
    protected $fillable = [
        'question_id',
        'option_text',
        'score',
        'sort_order',
    ];

    public function question()
    {
        return $this->belongsTo(QualityAssuranceQuestion::class, 'question_id');
    }
}
