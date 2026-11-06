<?php

namespace App\Listeners\Node;

use App\Events\ExampleEvent;
use App\Events\NodeActivated;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class PromosListener
{

    protected $promoClasses = [
//        1 => 'App\Models\Promo\DeluxeBonusPromo'
    ];

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param NodeActivated $event
     * @return void
     */
    public function handle(NodeActivated $event)
    {
        $node = $event->node;
        $user = $node->user;
        $referrer = $user->referrer;
        $package = $event->package;

        // for now we have no promos on secondary activation.
        if ($node->type != 1 || !$referrer)
            return;

        foreach ($this->promoClasses as $promoClass) {
            $promo = app()
                ->makeWith($promoClass, [
                    'user' => $user,
                    'payload' => ['package' => $package, 'node' => $node]
                ]);

            if ($promo->verify())
                $promo->reward();
        }
    }

}