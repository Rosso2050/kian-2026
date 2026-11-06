<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class QualityAssuranceAnswer extends Model
{
    protected $fillable = [
        'quality_assurance_record_id',
        'question_id',
        'selected_option_id',
        'answer_text',
        'score',
    ];

    public function record()
    {
        return $this->belongsTo(QualityAssuranceRecord::class, 'quality_assurance_record_id');
    }

    public function question()
    {
        return $this->belongsTo(QualityAssuranceQuestion::class, 'question_id');
    }

    public function selectedOption()
    {
        return $this->belongsTo(QualityAssuranceQuestionOption::class, 'selected_option_id');
    }
}
