<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected $table = 'support_messages';

    protected $fillable = [
        'support_ticket_id',
        'sender_user_id',
        'sender_admin_id',
        'type',
        'is_internal',
        'message',
        'legacy_question_id',
        'metadata',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
        'metadata' => 'array',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }

    public function senderUser()
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function senderAdmin()
    {
        return $this->belongsTo(User::class, 'sender_admin_id');
    }

    public function attachments()
    {
        return $this->hasMany(SupportMessageAttachment::class, 'support_message_id');
    }
}
