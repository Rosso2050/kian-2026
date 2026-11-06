<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class PackageRecordedCourse extends Model
{
    protected $fillable = [
        'package_id',
        'recorded_course_id',
    ];

    public function package()
    {
        return $this->belongsTo(Product::class, 'package_id');
    }

    public function recordedCourse()
    {
        return $this->belongsTo(RecordedCourse::class, 'recorded_course_id');
    }
}

