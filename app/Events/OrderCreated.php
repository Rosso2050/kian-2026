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

class OrderCreated extends Event
{
    public $user;
    public $order;
    public $purchaseType;
    public $propagationType;

    /**
     * Create the event listener for Order creation
     *
     * @param $order
     * @param null $user
     * @param string $propagationType
     */
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct($order, $user=null, $propagationType=null)
    {
        $this->user = $user;
        $this->order = $order;
        $this->propagationType = $propagationType;
    }
}