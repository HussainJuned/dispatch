<?php

use Illuminate\Support\Facades\Schedule;

// Every night, the public demo forgets what visitors wrote (see App\Console\Commands\ResetDemo).
// The server runs `php artisan schedule:run` every minute.
Schedule::command('dispatch:reset-demo')
    ->dailyAt(config('dispatch.demo.reset_at'))
    ->when(fn () => config('dispatch.demo.enabled'))
    ->withoutOverlapping()
    ->onOneServer();
