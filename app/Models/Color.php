<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Color extends Model
{
    protected $table = 'pr_colors';

    protected $fillable = [
        'pr_id',
        'color',
        'created_by_user_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'pr_id', 'id');
    }
}