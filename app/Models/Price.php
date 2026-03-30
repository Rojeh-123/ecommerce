<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Price extends Model
{
    protected $table = 'pr_prices';

    protected $fillable = [
        'pr_id',
        'name',
        'price',
        'qnty',
        'discount',
        'created_by_user_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'pr_id', 'id');
    }
}