<?php

namespace App\Console\Commands;

use App\Services\ProductPromotionService;
use Illuminate\Console\Command;

class ExpireProductPromotions extends Command
{
    protected $signature = 'promotions:expire';

    protected $description = 'Reset promotional product prices when the global promotion expires';

    protected $service;

    public function __construct(ProductPromotionService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function handle()
    {
        if ($this->service->expireIfDue()) {
            $this->info('Product promotions expired and prices restored.');
            return 0;
        }

        $this->line('No promotion expiration due.');
        return 0;
    }
}
