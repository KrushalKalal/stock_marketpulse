<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stock_prices';

    protected $fillable = [
        'symbol', 'name', 'exchange', 'last_price', 'open_price',
        'high_price', 'low_price', 'close_price', 'updated_at'
    ];

    public $timestamps = false;
}
