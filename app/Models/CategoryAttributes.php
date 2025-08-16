<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryAttributes extends Model
{
    protected $table = 'CategoryAttributes';
protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Key',
        'CategoryId',
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'CategoryId', 'Id');
    }
}
