<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Rate extends Model
{
    protected $table = 'pr_rate';

    protected $fillable = [
        'pr_id',
        'customer_id',
        'rate',
        'status',
        'comment',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'pr_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }
}