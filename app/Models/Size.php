<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Size extends Model
{
    protected $table = 'pr_sizes';

    protected $fillable = [
        'pr_id',
        'size',
        'created_by_user_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'pr_id', 'id');
    }
}