<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'areas';

    protected $fillable = [
        'name',
        'province_id'
    ];

    public function addresses()
    {
        return $this->hasMany(Customer_address::class, 'area_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function delivery_cost()
    {
        return $this->hasOne(Delivery_cost::class);
    }
}