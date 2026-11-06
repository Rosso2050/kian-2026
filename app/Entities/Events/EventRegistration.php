<?php

namespace App\Entities\Events;

use Illuminate\Database\Eloquent\Model;
use App\Entities\User;

class EventRegistration extends Model
{
    protected $guarded = [];
    protected $casts = [
        'custom_fields' => 'array',
        'is_installment' => 'boolean',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function event() {
        return $this->belongsTo(Event::class);
    }

    public function rate() {
        return $this->belongsTo(EventRate::class);
    }

    public function payments() {
        return $this->hasMany(EventPayment::class, 'registration_id');
    }
}
