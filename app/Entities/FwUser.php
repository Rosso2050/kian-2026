<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/19/18
 * Time: 1:51 AM
 */

namespace App\Entities;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;

class FwUser extends User implements Authenticatable
{
    protected $table = 'users';

    protected $networkClass = UserNode::class;

//    // todo unify
//    protected $transactionIds = [
//        'direct_transfer' => 1,
//        'added_to_network' => 13,
//        'purchases' => 14,
//        'activation' => 15,
//        'checks' => 16,
//        'bonuses' => 18,
//        'direct_commission' => 19,
//        'expired_em' => 9,
//        'pc_redeem' => 11,
//        'pc_purchases' => 12,
//        'ds_purchases' => 31
//    ];

    protected static function boot()
    {
        parent::boot();

//        static::addGlobalScope('userType', function (Builder $builder) {
//            $builder->where('type', '=', 3);
//        });
    }

    public function newFromBuilder($attributes = [], $connection = null)
    {
        $model = $this->newInstance([], true);

        $model->setRawAttributes((array)$attributes, true);

        $model->setConnection($connection ?: $this->getConnectionName());

        if ($model->type == 1) {
            $fw = new User;
            $data = $fw->newFromBuilder($model->toArray());
            return $data;
        }

        return $model;
    }
}