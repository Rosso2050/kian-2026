<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SupportMessageAttachment extends Model
{
    protected $table = 'support_message_attachments';

    protected $fillable = [
        'support_message_id',
        'storage_disk',
        'path',
        'original_name',
        'mime_type',
        'extension',
        'size',
        'width',
        'height',
        'sha1',
    ];

    public function message()
    {
        return $this->belongsTo(SupportMessage::class, 'support_message_id');
    }
}
