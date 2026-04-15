<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoldHolding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'holding_id',
        'symbol',
        'avgPrice',
        'sellPrice',
        'quantity',
        'pnl',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function holding()
    {
        return $this->belongsTo(Holding::class);
    }
}