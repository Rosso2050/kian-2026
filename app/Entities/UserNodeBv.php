<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:20 AM
 */

namespace App\Entities;


use Illuminate\Database\Eloquent\Model;

class UserNodeBv extends Model
{
    protected $table = "node_bv";

    protected $fillable = [
        'node_id',
        'bv_left',
        'bv_right',
        'total_bv_left',
        'total_bv_right'
    ];

    public function node()
    {
        return $this->belongsTo(UserNode::class, 'node_id', 'id');
    }

}