<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Cart extends Model
{
    protected $table = 'cart';

    protected $fillable = [
        'user_id',
        'pr_id',
        'qnty',
        'color',
        'size',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class , 'pr_id', 'id');
    }
}