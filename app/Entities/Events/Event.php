<?php

namespace App\Entities\Events;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'tshirt_sizes' => 'array',
        'require_approval' => 'boolean',
        'has_tshirt' => 'boolean',
        'active_agencies_only' => 'boolean',
        'refund_percent' => 'integer',
        'refund_eligibilty_period' => 'date',
    ];

    public function rates() {
        return $this->hasMany(EventRate::class);
    }
    
    public function fields() {
        return $this->hasMany(EventField::class);
    }

    public function registrations() {
        return $this->hasMany(EventRegistration::class);
    }
}
