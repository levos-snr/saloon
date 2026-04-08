<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\PromotionEngineService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('promotions:generate', function (PromotionEngineService $engine) {
    $count = $engine->runDailyGeneration();
    $this->info("Generated {$count} personalized offers.");
})->purpose('Generate daily in-app promotions');

Schedule::command('promotions:generate')->dailyAt('00:10');
