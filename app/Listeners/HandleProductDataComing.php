<?php

namespace App\Listeners;

use App\Events\orderCommng;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class HandleProductDataComing
{
    
   
    public function __construct()
    {
    
    }

    public function handle(orderCommng $event): void
    {
        log::info("the massge " . $event->mas);
    }
}
