<?php

namespace App\Http\Controllers;
use App\Contracts\PaymentGateway;
use App\Events\newssevd;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // ← أضف هذا السطر
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Events\orderCommng;
use App\Events\productdataComing;

class PSroduct extends Controller 
{
    protected $payment;


   public function __construct(PaymentGateway $payment)
{
    $this->payment = $payment;
}
        

    
      public function store()
    {
        
    }

}