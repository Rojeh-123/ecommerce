<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment_method extends Model
{
    protected $table = 'Payment_methods';

    protected $fillable = [
        'icon',
        'name',
        'created_by_user_id',
    ];
}