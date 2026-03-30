<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Packaging extends Model
{
    protected $table = 'pr_packaging';

    protected $fillable = [
        'pr_id',
        'name',
        'details',
        'created_by_user_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'pr_id', 'id');
    }
}