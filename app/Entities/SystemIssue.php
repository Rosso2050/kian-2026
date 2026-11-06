<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

class SystemIssue extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'leader_id',
        'description',
        'issue_reason',
        'solution_details',
        'status'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'user_id' => 'integer',
        'leader_id' => 'integer',
        'status' => 'string'
    ];

    /**
     * Status constants
     */
    const STATUS_NEW = 'new';
    const STATUS_SOLVED = 'solved';

    /**
     * Get all available statuses
     *
     * @return array
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_SOLVED => 'Solved'
        ];
    }

    /**
     * Get the user that owns the system issue.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the leader that is assigned to the system issue.
     */
    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    /**
     * Get the images for the system issue.
     */
    public function images()
    {
        return $this->hasMany('App\SystemIssueImage');
    }

    /**
     * Get the recordings for the system issue.
     */
    public function recordings()
    {
        return $this->hasMany('App\SystemIssueRecording');
    }

    /**
     * Get the team through the user relationship.
     */
    public function team()
    {
        return $this->hasOneThrough(
            'App\Entities\Team',
            'App\Entities\User',
            'id', // Foreign key on users table
            'id', // Foreign key on teams table
            'user_id', // Local key on system_issues table
            'team_id' // Local key on users table
        );
    }

    /**
     * Scope a query to only include new issues.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNew($query)
    {
        return $query->where('status', self::STATUS_NEW);
    }

    /**
     * Scope a query to only include solved issues.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSolved($query)
    {
        return $query->where('status', self::STATUS_SOLVED);
    }

    /**
     * Check if the issue is new
     *
     * @return bool
     */
    public function isNew()
    {
        return $this->status === self::STATUS_NEW;
    }

    /**
     * Check if the issue is solved
     *
     * @return bool
     */
    public function isSolved()
    {
        return $this->status === self::STATUS_SOLVED;
    }

    /**
     * Mark the issue as solved
     *
     * @return bool
     */
    public function markAsSolved()
    {
        return $this->update(['status' => self::STATUS_SOLVED]);
    }

    /**
     * Mark the issue as new
     *
     * @return bool
     */
    public function markAsNew()
    {
        return $this->update(['status' => self::STATUS_NEW]);
    }
}