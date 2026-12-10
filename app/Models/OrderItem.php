<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_name',
        'price', 'quantity', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'subtotal' => 'float',
            'quantity' => 'integer',
        ];
    }
}