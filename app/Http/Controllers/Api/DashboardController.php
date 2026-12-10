<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Order::whereDate('created_at', today());

        return [
            'today_revenue' => (float) (clone $today)->sum('total'),
            'today_orders' => (clone $today)->count(),
            'low_stock_products' => Product::where('stock', '<=', 5)->orderBy('stock')->get(),
        ];
    }
}