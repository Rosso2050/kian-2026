<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportDepartment extends Model
{
    protected $table = 'support_departments';

    protected $fillable = [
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

    public function subdepartments()
    {
        return $this->hasMany(SupportSubdepartment::class, 'support_department_id')->orderBy('sort_order');
    }

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class, 'support_department_id');
    }

    public function displayName()
    {
        if (app()->getLocale() === 'ar') {
            return $this->name_ar ?: $this->name_en;
        }

        return $this->name_en ?: $this->name_ar;
    }
}
