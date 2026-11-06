<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Entities\SystemIssue;

class SystemIssueImage extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'system_issue_id',
        'image_path',
        'original_name',
        'mime_type',
        'file_size'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'system_issue_id' => 'integer',
        'file_size' => 'integer'
    ];

    /**
     * Get the system issue that owns the image.
     */
    public function systemIssue()
    {
        return $this->belongsTo(SystemIssue::class);
    }
}
