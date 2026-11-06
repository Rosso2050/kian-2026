<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportTicketLog extends Model
{
    protected $table = 'support_ticket_logs';

    protected $fillable = [
        'support_ticket_id',
        'actor_user_id',
        'action',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}
