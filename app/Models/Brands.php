<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    protected $table = 'brands';

    protected $fillable = [
        'logo',
        'name',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    public function products()
    {
        return $this->hasMany(Products::class, 'brand_id', 'id');
    }
}