<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:20 AM
 */

namespace App\Entities;

use App\Collections\NodesCollection;
use App\Traits\Node\Binary;
use App\Traits\Node\hasBv;
use App\Traits\Node\hasBvMorphs;
use App\Traits\Node\hasNetwork;
use App\Traits\Node\hasTransactions;

use Baum\Node;

class UserNode extends Node
{
    use Binary, hasTransactions, hasBv, hasNetwork, hasBvMorphs;

    public $userClass = User::class;

    public $bvClass = UserNodeBv::class;

    public $timestamps = false;

    protected $table = "tree";

    protected $parentColumn = "pid";

    protected $leftColumn = 'lft';

    // 'rgt' column name
    protected $rightColumn = 'rght';

    // 'depth' column name
    protected $depthColumn = 'depth';

    // guard attributes from mass-assignment
    protected $guarded = array('id', 'pid', 'lft', 'rght', 'depth');

    protected $fillable = [
        'type', 'active', 'name', 'uid', 'position'
    ];

    protected $transactionIds = [
        'purchase' => 3,
        'add_to_network' => 2,
        'activation' => 4,
        'activation_reward' => 6,
        'checks' => 5,
        'flash_out' => 10,
        'direct_commission' => 8
    ];

    protected $bv_transaction_types = [3, 6];

    public function parent()
    {
        return $this->belongsTo($this->getModel(), 'pid', 'id');
    }

    public function user()
    {
        return $this->belongsTo($this->userClass, 'uid');
    }

    public function newCollection(array $models = []): \Baum\Extensions\Eloquent\Collection
    {
        return new NodesCollection($models);
    }

    public function getPlanAttribute()
    {
        return $this->plans[$this->type] ?? null;
    }
}