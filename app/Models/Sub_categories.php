<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Main_categories;
use App\Models\Products;

class Sub_categories extends Model
{
    protected $fillable = [
        'name',
        'photo',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    public function main_category()
    {
        return $this->belongsTo(Main_categories::class, 'main_category_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(Products::class, 'sub_category_id', 'id');
    }
}