<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class VigorMember.
 *
 * @package namespace App\Entities;
 */
class VigorMember extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'image_id',
        'type',
        'show'
    ];

    public function image()
    {
        return $this->belongsTo(Image::class);
    }

}
