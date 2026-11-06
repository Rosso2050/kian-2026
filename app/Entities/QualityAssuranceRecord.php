<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class QualityAssuranceRecord extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'status',
        'initial_voice_record',
        'initial_call_date',
        'initial_uploaded_by_admin_id',
        'followup_voice_record',
        'followup_call_date',
        'followup_uploaded_by_admin_id',
        'client_score',
        'answered_by_admin_id',
        'note',
    ];

    protected $dates = [
        'initial_call_date',
        'followup_call_date',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function answers()
    {
        return $this->hasMany(QualityAssuranceAnswer::class, 'quality_assurance_record_id')
            ->with(['question', 'selectedOption'])
            ->orderBy('question_id');
    }

    public function answeredByAdmin()
    {
        return $this->belongsTo(User::class, 'answered_by_admin_id');
    }

    public function initialUploadedByAdmin()
    {
        return $this->belongsTo(User::class, 'initial_uploaded_by_admin_id');
    }

    public function followupUploadedByAdmin()
    {
        return $this->belongsTo(User::class, 'followup_uploaded_by_admin_id');
    }
}
