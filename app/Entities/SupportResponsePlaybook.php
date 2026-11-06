<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportResponsePlaybook extends Model
{
    protected $table = 'support_response_playbooks';

    protected $fillable = [
        'support_department_id',
        'support_subdepartment_id',
        'source_type',
        'title',
        'trigger_keywords',
        'response_template',
        'follow_up_template',
        'requires_week',
        'auto_enabled',
        'confidence_threshold',
        'sample_count',
        'last_refreshed_at',
    ];

    protected $casts = [
        'trigger_keywords' => 'array',
        'requires_week' => 'boolean',
        'auto_enabled' => 'boolean',
        'confidence_threshold' => 'float',
        'sample_count' => 'integer',
        'last_refreshed_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(SupportDepartment::class, 'support_department_id');
    }

    public function subdepartment()
    {
        return $this->belongsTo(SupportSubdepartment::class, 'support_subdepartment_id');
    }
}
