<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

$HOURS_IN_DAY = 24;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('telescope:prune --hours=' . (3 * $HOURS_IN_DAY))->daily();

Schedule::command('queue:prune-batches  --hours=' . (3 * $HOURS_IN_DAY))->daily();

Schedule::command('horizon:snapshot')->everyFiveMinutes();
