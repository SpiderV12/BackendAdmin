<?php

namespace App\Providers;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use  App\Services\StripePayment;
use  App\Contracts\PaymentGateway;
use Illuminate\Support\Facades\Log;
use Cloudinary\Configuration\Configuration;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Cache\Events\KeyWritten;
use App\Events\PodcastProcessed;
use function Illuminate\Events\queueable;


class AppServiceProvider extends ServiceProvider
{
 
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class , StripePayment::class);
 
    }

   
   public function boot(): void
{

      
}

}
