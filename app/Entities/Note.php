<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'entity_type',
        'entity_id',
        'note',
        'created_by'
    ];

    public function Creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
