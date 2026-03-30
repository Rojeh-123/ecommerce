<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'provinces'; // adjust if table name is different

    protected $fillable = [
        'name', // assuming the province table has a 'name' field
    ];

    // Relation to addresses
    public function addresses()
    {
        return $this->hasMany(Customer_address::class, 'province_id');
    }
}