<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $table = 'Categories';
protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'NameCategory',
    ];

    public function attributes()
    {
        return $this->hasMany(CategoryAttributes::class, 'CategoryId', 'Id');
    }
}
