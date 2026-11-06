<?php

namespace App\Entities;

use Baum\Node;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class UserNodeDS.
 *
 * @package namespace App\Entities;
 */
class UserNodeDS extends Node implements Transformable
{
    use TransformableTrait;

    public $timestamps = false;

    protected $table = "tree_ds";

    protected $parentColumn = "pid";

    protected $leftColumn = 'lft';

    // 'rgt' column name
    protected $rightColumn = 'rght';

    // 'depth' column name
    protected $depthColumn = 'depth';

    // guard attributes from mass-assignment
    protected $guarded = array('id', 'pid', 'lft', 'rght', 'depth');

    public function parent()
    {
        return $this->belongsTo(UserNodeDS::class, 'pid', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'uid');
    }
}
