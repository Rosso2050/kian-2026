<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class ArchiveUserVoice extends Model
{
    protected $table = 'archive_user_voice';
    
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
