<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer_address extends Model
{
    protected $table = 'customers_addresses';

    protected $fillable = [
        'customer_id',
        'address_label',
        'location',
        'province_id',
        'area_id',
        'street_name',
        'building_no',
        'building_name',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
}