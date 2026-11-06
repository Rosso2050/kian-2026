<?php


namespace App\Traits\UserCard;


use Carbon\Carbon;

trait Expires
{

    public function scopeExpired($q)
    {
        return $q->where('expiry_date', '<', Carbon::now());
    }

    public function scopeWillExpireAt($q, $date)
    {
        return $q->where('expiry_date', '<', $date);
    }

    public function expire()
    {
        $this->status = 2;
        return $this->save();
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date < Carbon::now();
    }

    public function getStatusSlugAttribute()
    {
        return $this->statuses[$this->status];
    }


}