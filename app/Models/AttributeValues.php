<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeValues extends Model
{
    protected $table = 'AttributeValues';

protected $primaryKey = 'Id';
    public $timestamps = false; 

    protected $fillable = [
        'CategoryAttributeId',
        'ProductId',
        'Value',
    ];

    public function categoryAttribute()
    {
        return $this->belongsTo(CategoryAttributes::class, 'CategoryAttributeId', 'Id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'ProductId', 'Id');
    }
}
