<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:20 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class NodeBvHistory extends Model
{
    protected $table = "node_bv_history";

    protected $fillable = [
        'node_id',
        'network_id',
        'object_id',
        'object_type',
        'amount',
        'nodes'
    ];

    protected $historyTypes = [
        1 => 'Normal purchase',
        2 => 'Update nodes',
        3 => 'Purchased before being added to network',
        4 => 'Decrease from network (Refund)',
        5 => 'Add to network (Move)',
        6 => 'Special OP (Move)',
        7 => 'Add Tracking Center',
    ];

    protected $networks = [
        1 => ['name' => 'Binary Network', 'model' => UserNode::class],
        3 => ['name' => 'FF Network', 'model' => UserNode::class]
    ];

    public function getHistoryTypeNameAttribute()
    {
        return $this->historyTypes[$this->object_type];
    }

    public function node()
    {
        return $this->belongsTo($this->nodeModel(), 'node_id', 'id');
    }

    public function nodeModel()
    {
        return $this->networks[$this->network_id]['model'];
    }

    public function nodeNetwork()
    {
        return $this->networks[$this->network_id];
    }

}