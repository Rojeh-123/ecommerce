<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'delivery_name',
        'delivery_number',
        'area_id',
        'subtotal',
        'discount',
        'delivery_fee',
        'total',
        'payment_method',
        'payment_status',
        'order_status',
        'notes',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class , 'area_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class , 'order_id');
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class , 'order_id')->orderBy('created_at', 'desc');
    }
}
