<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery_cost extends Model
{
    protected $table = 'delivery_cost';

    protected $fillable = [
        'area_id',
        'province_id',
        'delivery_cost',
        'estimated_days',
        'is_active',
        'updated_by_user_id',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}