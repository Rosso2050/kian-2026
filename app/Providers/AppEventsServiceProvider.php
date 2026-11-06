<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/20/18
 * Time: 4:48 PM
 */

namespace App\Providers;


class AppEventsServiceProvider extends EventServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'App\Events\ExampleEvent' => [
            'App\Listeners\ExampleListener',
        ],

        'App\Events\OrderCreated' => [
            'App\Listeners\Order\CreateUserCards',
//            'App\Listeners\Order\ReleaseCashback',
            'App\Listeners\Order\PropagateBv'
        ],

        'App\Events\AddedToNetwork' => [
            'App\Listeners\Order\PropagateBv'
        ],
        'App\Events\AddedTrackingCenter' => [
            'App\Listeners\Node\TcBvPropagation',
            'App\Listeners\Node\TCActivationReward',
        ],

        'App\Events\NodeActivated' => [
            'App\Listeners\Node\ActivationReward',
            'App\Listeners\Node\PromosListener',
            'App\Listeners\Node\QualificationListener',
            'App\Listeners\Node\RankUpgradeListener',
        ]
    ];
}