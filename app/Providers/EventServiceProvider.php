<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Listeners\HandleProductDataComing;
use App\Events\orderCommng;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

class EventServiceProvider extends ServiceProvider
{
   
    public function register(): void
    {

    }

   
    public function boot(): void
    {
        
    }
}
