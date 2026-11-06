<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportTicketRating extends Model
{
    protected $table = 'support_ticket_ratings';

    protected $fillable = [
        'support_ticket_id',
        'user_id',
        'rating',
        'comment',
        'rated_at',
    ];

    protected $casts = [
        'rated_at' => 'datetime',
        'rating' => 'integer',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}
