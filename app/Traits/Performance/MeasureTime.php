<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/21/18
 * Time: 8:22 PM
 */

namespace App\Traits\Performance;


use Illuminate\Support\Facades\Log;

trait MeasureTime
{
    protected $time_start = [];
    protected $time_end = [];
    protected $time = [];

    public function startMeasure($slug)
    {
        $this->time_start[$slug] = microtime(true);
    }

    public function stopMeasuring($slug, $name = null, $properties = [])
    {
        if(!isset($this->time_start[$slug]))
            return;

        $this->time_end[$slug] = microtime(true);
        $this->time[$slug] = $this->time_end[$slug] - $this->time_start[$slug];

        if($name == null)
            $name = $slug;

        Log::withName('performance')
            ->info($name . ': [' . $this->time[$slug] . '](seconds)', $properties);
    }
}