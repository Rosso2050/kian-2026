<?php

namespace App\Entities\Events;

use Illuminate\Database\Eloquent\Model;

class EventPayment extends Model
{
    protected $guarded = [];

    public function registration() {
        return $this->belongsTo(EventRegistration::class, 'registration_id');
    }
}
