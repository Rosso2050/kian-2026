<?php

namespace App\Entities\Events;

use Illuminate\Database\Eloquent\Model;

class EventField extends Model
{
    protected $guarded = [];
    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];

    public function event() {
        return $this->belongsTo(Event::class);
    }
}
