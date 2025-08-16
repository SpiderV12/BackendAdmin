<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDetails extends Model
{
    protected $table = 'ProductDetails';

    public $timestamps = false; 

    protected $primaryKey = 'ProductId';

    protected $fillable = [
        'ProductId',
        'Brand',
        'CategoryId',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'ProductId', 'Id');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'CategoryId', 'Id');
    }
}
