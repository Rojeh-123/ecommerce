<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'order_status_history';

    // The migration doesn't have an updated_at column, only created_at.
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'old_status',
        'new_status',
        'updated_by',
        'reason',
        'created_at', // Allow mass assignment if passing explicitly
    ];

    public function order()
    {
        return $this->belongsTo(Order::class , 'order_id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class , 'updated_by');
    }
}
