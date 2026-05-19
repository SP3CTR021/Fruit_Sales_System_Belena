<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fruit extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'category',
        'price_per_kg',
        'stock_quantity',
        'description',
        'availability',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
