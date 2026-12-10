<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'invoice_no', 'user_id', 'cashier_name',
        'total', 'cash_received', 'change_due',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'float',
            'cash_received' => 'float',
            'change_due' => 'float',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}