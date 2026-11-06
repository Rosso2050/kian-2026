<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportSubdepartment extends Model
{
    protected $table = 'support_subdepartments';

    protected $fillable = [
        'support_department_id',
        'slug',
        'name_ar',
        'name_en',
        'description',
        'is_active',
        'requires_week',
        'automatic_response_enabled',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'requires_week' => 'boolean',
        'automatic_response_enabled' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function department()
    {
        return $this->belongsTo(SupportDepartment::class, 'support_department_id');
    }

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class, 'support_subdepartment_id');
    }

    public function displayName()
    {
        if (app()->getLocale() === 'ar') {
            return $this->name_ar ?: $this->name_en;
        }

        return $this->name_en ?: $this->name_ar;
    }
}
