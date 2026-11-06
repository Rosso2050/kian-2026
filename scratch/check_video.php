<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$c = App\Entities\SiteContent::find(1);
echo 'logo_video: ' . var_export($c ? $c->logo_video : null, true) . PHP_EOL;
