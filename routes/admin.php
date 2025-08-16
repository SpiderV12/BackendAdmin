<?php
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Schema;
use App\Models\Products;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use   PhpAmqpLib\Message\AMQPMessage;
use App\Models\AttributeValues;
use App\Models\Categories;
use App\Models\CategoryAttributes;
use App\Models\ProductDetails;
use Kafka\Produce;
use PhpParser\Node\Expr\List_;
use App\Http\Controllers\ProductControlle;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Support\Facades\Storage;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Api\Exception\ApiError;
use Cloudinary\Configuration\Configuration;

Route::post('/productadd', [ProductControlle::class , 'CreateProducr'] );


Route::get('/productDealte/{name}',[ProductControlle::class , 'DealateProducr']);


Route::post('/productUpdate',[ProductControlle::class , 'UpdateProduct']);
