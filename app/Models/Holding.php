<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'symbol',
        'avgPrice',
        'ltp',
        'quantity',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function soldHoldings()
    {
        return $this->hasMany(SoldHolding::class);
    }
}