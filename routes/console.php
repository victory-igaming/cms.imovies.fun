<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Run the sync every day at midnight
//Schedule::command('movies:sync-trending')->daily();

// Sync trending daily movies every 6 hours
Schedule::command('movies:sync day')->everySixHours();

// Sync weekly trending once a week
Schedule::command('movies:sync week')->weekly();

// Sync popular movies every night at midnight
Schedule::command('movies:sync popular')->daily();
