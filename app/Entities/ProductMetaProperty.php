<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class ProductMetaProperty.
 *
 * @package namespace App\Entities;
 */
class ProductMetaProperty extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'key',
        'metadata'
    ];

    protected $casts = ['metadata' => 'array'];

    public function scopeByKey($query, $key)
    {
        return $query->where('key', $key);
    }

    public function product()
    {
        return $this->belongsTo('App\Entities\Product');
    }
}
