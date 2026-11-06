<?php

namespace App\Entities;

use App\Collections\NodesCollection;
use App\Traits\Node\Binary;
use App\Traits\Node\hasBv;
use App\Traits\Node\hasNetwork;
use App\Traits\Node\hasTransactions;
use Baum\Node;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class FwUserNode.
 *
 * @package namespace App\Entities;
 */
class FwUserNode extends Node implements Transformable
{
    use TransformableTrait,
        Binary,
        hasTransactions,
        hasBv,
        hasNetwork;

    public $userClass = FwUser::class;

    public $bvClass = FwNodeBv::class;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = array('id', 'parent_id', 'lft', 'rgt', 'depth');

    protected $fillable = [
        'type', 'active', 'name', 'uid', 'position'
    ];

    protected $transactionIds = [
        'purchase' => 14,
        'add_to_network' => 13,
        'activation' => 15,
        'activation_reward' => 6,
        'checks' => 16,
        'flash_out' => 17,
        'direct_commission' => 19
    ];

    protected $bv_transaction_types = [14, 6];

    public function user()
    {
        return $this->belongsTo($this->userClass, 'uid');
    }

    public function newCollection(array $models = []): \Baum\Extensions\Eloquent\Collection
    {
        return new NodesCollection($models);
    }
}
