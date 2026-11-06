<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportSetting extends Model
{
    protected $table = 'support_settings';
    public $incrementing = false;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'auto_response_enabled',
        'legacy_archive_enabled',
        'first_response_sla_minutes',
        'resolution_sla_minutes',
        'default_priority',
    ];

    protected $casts = [
        'auto_response_enabled' => 'boolean',
        'legacy_archive_enabled' => 'boolean',
        'first_response_sla_minutes' => 'integer',
        'resolution_sla_minutes' => 'integer',
    ];

    public static function current()
    {
        return static::query()->firstOrCreate(['id' => 1], [
            'auto_response_enabled' => true,
            'legacy_archive_enabled' => true,
            'first_response_sla_minutes' => 240,
            'resolution_sla_minutes' => 1440,
            'default_priority' => 'normal',
        ]);
    }
}
