<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NodeActivated extends Event
{
    public $node;
    public $package;

    /**
     * Create a new event instance.
     *
     * @param $node
     * @param $package
     */

    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct($node, $package)
    {
        $this->node = $node;
        $this->package = $package;
    }
}