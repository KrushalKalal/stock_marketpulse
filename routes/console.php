<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//Schedule::command('fetch:stocks')->everyMinute();

Artisan::command('fetch:stocks', function () {
 Artisan::call(\App\Console\Commands\FetchStocksCommand::class);
});

Artisan::command('stocks:update-symbols', function () {
    Artisan::call(\App\Console\Commands\UpdateStockSymbolsCommand::class);
});



// Schedule::command('fetch:index-stocks')->everyMinute();
