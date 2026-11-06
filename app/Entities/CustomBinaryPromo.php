<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class CustomBinaryPromo extends Model
{
    protected $table = 'custom_binary_promos';

    protected $fillable = [
        'user_id',
        'expiry_date',
        'check_amount',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'check_amount' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
