<?php

namespace App\Entities\Events;

use Illuminate\Database\Eloquent\Model;

class EventRate extends Model
{
    protected $guarded = [];
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'remaining_deadline' => 'datetime',
        'allow_installments' => 'boolean',
    ];

    public function event() {
        return $this->belongsTo(Event::class);
    }
}
