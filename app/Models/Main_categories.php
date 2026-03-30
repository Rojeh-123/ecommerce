<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sub_categories;
use App\Models\Products;

class Main_categories extends Model
{
    protected $table = 'main_categories';

    protected $fillable = [
        'photo',
        'name',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    public function sub_categories()
    {
        return $this->hasMany(Sub_categories::class, 'main_category_id', 'id');
    }

    public function Products()
    {
        return $this->hasMany(Products::class, 'main_category_id', 'id');
    }
}