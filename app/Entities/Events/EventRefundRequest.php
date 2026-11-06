<?php

namespace App\Entities\Events;

use Illuminate\Database\Eloquent\Model;
use App\Entities\User;

class EventRefundRequest extends Model
{
    protected $guarded = [];

    public function registration()
    {
        return $this->belongsTo(EventRegistration::class, 'event_registration_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
