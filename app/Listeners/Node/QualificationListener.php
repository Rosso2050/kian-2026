<?php

namespace App\Listeners\Node;

use App\Events\NodeActivated;
use Illuminate\Support\Facades\Log;

class QualificationListener
{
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

        if ($user->is_qualified == 1)
            return;

        // verify and persist status
        $user->isQualified(true);


        $referrer = $user->referrer;

        if ($referrer && $referrer->is_qualified != 1)
            $referrer->isQualified(true);

    }
}