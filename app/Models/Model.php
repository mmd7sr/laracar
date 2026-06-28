<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as ModelClass;

class Model extends ModelClass
{

   protected $fillable = [
        'name',
        'brand_id'
    ];
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
