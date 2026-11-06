<?php


namespace App\Listeners\Node;


use App\Events\AddedTrackingCenter;

class TcBvPropagation
{
    protected $node;
    protected $bv;


    public function handle(AddedTrackingCenter $event)
    {
        $node = $event->node;
        $bv = $event->bv;

        if (!$node || $bv < 1)
            return;

        $node->updateParentsBV($bv, $node->id, 7);

    }
}