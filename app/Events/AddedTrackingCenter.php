<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/20/18
 * Time: 5:11 PM
 */

namespace App\Events;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class AddedTrackingCenter extends Event
{
    public $bv;
    public $node;
    public $package;

    /**
     * Create the event listener for Order creation
     *
     * @param $bv
     * @param $node
     */
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct($bv, $node,$package)
    {
        $this->bv = $bv;
        $this->node = $node;
        $this->package = $package;
    }
}