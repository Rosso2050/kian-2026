<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Question.
 *
 * @package namespace App\Entities;
 */
class Question extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ref_id',
        'guest_name',
        'guest_mobile',
        'category_id',
        'message',
        'photo',
        'answer',
        'answer_datetime',
        'answer_by',
        'solved',
        'solving_note',
        'assigned_to',
    ];


    public function User()
    {
        return $this->belongsTo('App\Entities\User','user_id');
    }
    public function Answerer()
    {
        return $this->belongsTo('App\Entities\User','answer_by');
    }
    public function AssignedTo()
    {
        return $this->belongsTo('App\Entities\User','assigned_to');
    }



}
