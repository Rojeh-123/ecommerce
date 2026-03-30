<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terms_and_conditions extends Model
{
    protected $table = 'terms_conditions';

    protected $fillable = [
        'text',
        'created_by_user_id',
        'updated_by_user_id',
    ];
}
