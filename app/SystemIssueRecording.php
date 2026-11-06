<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SystemIssueRecording extends Model
{
    protected $fillable = [
        'system_issue_id',
        'filename',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'duration'
    ];

    /**
     * Get the system issue that owns the recording.
     */
    public function systemIssue()
    {
        return $this->belongsTo(SystemIssue::class);
    }

    /**
     * Get the full URL for the recording file.
     */
    public function getUrlAttribute()
    {
        return asset( $this->file_path);
    }

    /**
     * Get human readable file size.
     */
    public function getFormattedSizeAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration) {
            return 'Unknown';
        }

        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
