<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class UserCourseContactProof extends Model
{
    protected $table = 'user_course_contact_proofs';

    protected $fillable = [
        'user_course_id',
        'user_recorded_course_id',
        'image',
        'notes',
        'admin_id',
    ];

    public function userCourse()
    {
        return $this->belongsTo(UserCourse::class, 'user_course_id');
    }

    public function userRecordedCourse()
    {
        return $this->belongsTo(UserRecordedCourse::class, 'user_recorded_course_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getImageUrlAttribute()
    {
        return url('uploads/course_contact_proofs/' . $this->image);
    }
}
