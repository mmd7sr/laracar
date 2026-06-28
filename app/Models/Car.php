<?php

namespace App\Models;

use App\Models\Model;

class Car extends Model
{
 protected $fillable = [
    'name',
    'model_id',
    'year_of_construction',
    'transmission',
    'mileage',
    'asking_price',
    'color',
    'description',
    'status',
];

    public function model()
{
    return $this->belongsTo(Model::class);
}
}
