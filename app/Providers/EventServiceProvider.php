<?php

namespace App\Providers;

use App\Events\AddedToNetwork;
use App\Events\AddedTrackingCenter;
use App\Events\NodeActivated;
use App\Events\OrderCreated;
use App\Listeners\Node\ActivationReward;
use App\Listeners\Node\PromosListener;
use App\Listeners\Node\QualificationListener;
use App\Listeners\Node\RankUpgradeListener;
use App\Listeners\Node\TCActivationReward;
use App\Listeners\Node\TcBvPropagation;
use App\Listeners\Order\CreateUserCards;
use App\Listeners\Order\PropagateBv;
use App\Listeners\Order\ReleaseCashback;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        OrderCreated::class => [
            CreateUserCards::class,
            ReleaseCashback::class,
            PropagateBv::class,
            \App\Listeners\Order\CreateUserRecordedCourses::class,
        ],
        AddedToNetwork::class => [
            PropagateBv::class,
        ],
        AddedTrackingCenter::class => [
            TcBvPropagation::class,
//            TCActivationReward::class,
        ],
        NodeActivated::class => [
//            ActivationReward::class,
//            PromosListener::class,
            QualificationListener::class,
            RankUpgradeListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
