<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class TransactionType.
 *
 * @package namespace App\Entities;
 */
class TransactionType extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    protected $casts = [
        'metadata' => 'array'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'type');
    }


}
