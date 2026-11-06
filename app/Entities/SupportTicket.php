<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $table = 'support_tickets';

    protected $fillable = [
        'ticket_no',
        'user_id',
        'legacy_question_id',
        'support_department_id',
        'support_subdepartment_id',
        'week_id',
        'subject',
        'status',
        'priority',
        'assigned_admin_id',
        'is_legacy',
        'auto_response_enabled',
        'requires_manual_review',
        'auto_resolution',
        'auto_response_pending',
        'auto_response_message_id',
        'auto_response_processed_at',
        'last_message_at',
        'resolved_at',
        'closed_at',
        'rated_at',
        'resolution_note',
    ];

    protected $casts = [
        'is_legacy' => 'boolean',
        'auto_response_enabled' => 'boolean',
        'requires_manual_review' => 'boolean',
        'auto_resolution' => 'boolean',
        'auto_response_pending' => 'boolean',
        'auto_response_processed_at' => 'datetime',
        'last_message_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
        'rated_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function department()
    {
        return $this->belongsTo(SupportDepartment::class, 'support_department_id');
    }

    public function subdepartment()
    {
        return $this->belongsTo(SupportSubdepartment::class, 'support_subdepartment_id');
    }

    public function week()
    {
        return $this->belongsTo(Week::class, 'week_id');
    }

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function messages()
    {
        return $this->hasMany(SupportMessage::class, 'support_ticket_id')->orderBy('id');
    }

    public function attachments()
    {
        return $this->hasManyThrough(SupportMessageAttachment::class, SupportMessage::class, 'support_ticket_id', 'support_message_id');
    }

    public function rating()
    {
        return $this->hasOne(SupportTicketRating::class, 'support_ticket_id');
    }

    public function logs()
    {
        return $this->hasMany(SupportTicketLog::class, 'support_ticket_id')->latest();
    }
}
