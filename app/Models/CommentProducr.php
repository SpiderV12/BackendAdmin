<?php

namespace App\Models;
use App\Models\ProductThing;
use Illuminate\Database\Eloquent\Model;
use App\Models\Products;
class CommentProducr extends Model {
   protected $table = 'CommentProducr';

protected $primaryKey = 'IdComment';
    public $timestamps = false; 
 protected $fillable = [
    'IdProduct',
        'title',
        'body',
    ];
    public function product() {

        $this->belongsTo(Products::class , "IdProduct" , 'Id');
     }
}