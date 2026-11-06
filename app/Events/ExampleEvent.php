<?php

namespace App\Events;

class ExampleEvent extends Event
{
    public $payload;

    /**
     * Create a new event instance.
     *
     * @param $payload
     */
    public function __construct($payload)
    {
        $this->payload = $payload;
    }
}