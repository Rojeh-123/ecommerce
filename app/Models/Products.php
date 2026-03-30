<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'price',
        'model',
        'main_category_id',
        'sub_category_id',
        'brand_id',
        'description',
        'datasheet',
        'qnty',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    public function main_categories()
    {
        return $this->belongsTo(Main_categories::class, 'main_category_id', 'id');
    }

    public function sub_categories()
    {
        return $this->belongsTo(Sub_categories::class, 'sub_category_id', 'id');
    }

    public function brands()
    {
        return $this->belongsTo(Brands::class, 'brand_id', 'id');
    }

    public function colors()
    {
        return $this->hasMany(Color::class, 'pr_id', 'id');
    }

    public function prices()
    {
        return $this->hasMany(Price::class, 'pr_id', 'id');
    }

    public function photos()
    {
        return $this->hasMany(Photo::class, 'pr_id', 'id');
    }

    public function packagings()
    {
        return $this->hasMany(Packaging::class, 'pr_id', 'id');
    }

    public function rate()
    {
        return $this->hasMany(Rate::class, 'pr_id', 'id');
    }

    public function sizes()
    {
        return $this->hasMany(Size::class, 'pr_id', 'id');
    }
}