<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
     protected $table = 'order_db';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'product',
        'quantity',
        'message',
    ];
}
