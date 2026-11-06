<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class QualityAssuranceQuestion extends Model
{
    protected $fillable = [
        'question_text',
        'answer_type',
        'show_on',
        'max_score',
        'sort_order',
        'is_active',
    ];

    public function isFreeText()
    {
        return $this->answer_type === 'free_text';
    }

    public function isMultipleChoice()
    {
        return $this->answer_type !== 'free_text';
    }

    public function options()
    {
        return $this->hasMany(QualityAssuranceQuestionOption::class, 'question_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function answers()
    {
        return $this->hasMany(QualityAssuranceAnswer::class, 'question_id');
    }
}
