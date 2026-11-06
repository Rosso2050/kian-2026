<?php


namespace App\Jobs\Migrations;


use App\Entities\UserCard;
use App\Jobs\Job;
use Carbon\Carbon;
use Carbon\CarbonInterval;

class UserCardExpiryDates extends Job
{

    protected $oldDate;

    protected $packages = [];

    public function __construct()
    {
        $this->oldDate = Carbon::create(2019, 6, 11, 0, 0, 0, TIMEZONE);

        $this->packages = [
            'pop' => [
                CarbonInterval::make('1month'),
                CarbonInterval::make('1month')
            ],
            'duxp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'brvp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'ultp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'mxp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'fmb' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('6month')
            ],
            'tri' => [
                CarbonInterval::make('1month'),
                CarbonInterval::make('1month')
            ],
            'mini-arb' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('1year')
            ],
            'arb-p' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('1year')
            ],
            'busimax' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'busiduxp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'busiultp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'busifmb' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'BPP' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'BPP2' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'BPP3' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'VIPN' => [
                CarbonInterval::make('3month'),
                CarbonInterval::make('3month')
            ],
            'MHAL' => [
                CarbonInterval::make('1month'),
                CarbonInterval::make('1month')
            ],
            'MHAL210' => [
                CarbonInterval::make('3month'),
                CarbonInterval::make('3month')
            ],
            'MHAL180' => [
                CarbonInterval::make('3month'),
                CarbonInterval::make('3month')
            ],
            'MHALVIP' => [
                CarbonInterval::make('2month'),
                CarbonInterval::make('2month')
            ]
        ];
    }

    public function getUserCards()
    {
        return UserCard::with('order')
            ->whereHas('product', function ($q) {
                $q->whereIn('product_code', array_keys($this->packages));
            })
            ->whereNull('expiry_date')
            ->get();
    }

    public function getExpiryDate($userCard)
    {
        $purchaseDate = $userCard->created_at;
        $code = $userCard->product->product_code;

        if ($purchaseDate < $this->oldDate)
            $expiry_date = $purchaseDate->add($this->packages[strtolower($code)][0]);
        else
            $expiry_date = $purchaseDate->add($this->packages[strtolower($code)][1]);

        return $expiry_date;
    }

    public function handle()
    {
        $this->getUserCards()->each(function ($card) {
            $card->expiry_date = $this->getExpiryDate($card);
            $card->save();
        });
    }
}