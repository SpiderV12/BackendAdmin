<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductThing;
use App\Models\CommentProducr;

class Products extends Model
{

    protected $table = 'Products';
protected $primaryKey = 'Id';
    public $timestamps = false; 

    protected $fillable = [
        'NameProduct',
        'Description',
        'Price',
    ];

    public function productDetails()
    {
        return $this->hasOne(ProductDetails::class, 'ProductId', 'Id');
    }

    public function attributeValues()
    {
        return $this->hasMany(AttributeValues::class, 'ProductId', 'Id');
    }
    public function productThing () {
        return $this->hasOne(ProductThing::class , "IdProduct" ,'Id');
    }
    public function comment () {
        return $this->hasOne(CommentProducr::class , "IdProduct" ,'Id');
    }
}
