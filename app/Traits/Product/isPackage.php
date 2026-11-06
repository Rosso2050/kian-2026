<?php


namespace App\Traits\Product;


use Carbon\Carbon;
use Carbon\CarbonInterval;

trait isPackage
{
    protected $packageType = [1,2];

    public function getPackages()
    {
        //================= Write Product Code in Lower Case ================
        return [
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
            'udep' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('1year')
            ],
            'ddep' => [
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
            'bpp' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'bpp2' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ],
            'bpp3' => [
                CarbonInterval::make('1year'),
                CarbonInterval::make('3month')
            ]
        ];
    }

    public function isPackage()
    {
        return $this->product_type > 0;
    }

    public function getExpiryIntervals($code)
    {
        return isset($this->getPackages()[strtolower($code)]) ? $this->getPackages()[strtolower($code)] : [];
    }

    public function getExpiryDateFromDate(Carbon $date,$expire_period_by_months)
    {
        if (!$this->isPackage())
            return null;

        $code = $this->product_code;

        $intervals = $this->getExpiryIntervals($code);

        if (!$intervals)
            return null;
            $expiryDate = $date->add($intervals[$expire_period_by_months]);

        return $expiryDate;
    }

}