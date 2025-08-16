<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;
class ProductThing extends Model {

       protected $table = 'ProductThing';

protected $primaryKey = 'IdProduct';
    public $timestamps = false; 

    protected $fillable = [
        'IdProduct',
        'ImageURL',
    ];
     public function product () {

        $this->belongsTo(Products::class , "IdProduct" , 'Id');
     }
}