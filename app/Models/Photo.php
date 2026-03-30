<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Photo extends Model
{
    protected $table = 'pr_photos';

    protected $fillable = [
        'pr_id',
        'photo',
        'created_by_user_id',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'pr_id', 'id');
    }
}