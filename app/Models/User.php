<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'mobile_number',
        'username',
        'account_type',
        'gender',
        'birthdate',
        'photo',
        'email_verified_at',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class, 'user_id', 'id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'user_id', 'id');
    }

    public function addresses()
    {
        return $this->hasMany(Customer_address::class, 'customer_id');
    }

    public function rate()
    {
        return $this->hasMany(Rate::class, 'customer_id');
    }
}