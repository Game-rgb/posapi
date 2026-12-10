<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{


    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->user()->role === 'cashier') {
            $query->where('user_id', $request->user()->id);
        }

        return $query->get();
    }

    public function show(Request $request, Order $order)
    {
        if ($request->user()->role === 'cashier' && $order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $order->load('items');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|distinct|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'cash_received' => 'required|numeric|min:0',
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $products = Product::whereIn('id', collect($data['items'])->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $lines = [];

            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']];
                $qty = $item['quantity'];

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => ["Not enough stock for {$product->name}. Available: {$product->stock}."],
                    ]);
                }

                $subtotal = round($product->price * $qty, 2);
                $total += $subtotal;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            $total = round($total, 2);

            if ($data['cash_received'] < $total) {
                throw ValidationException::withMessages([
                    'cash_received' => ['Cash received is less than the total.'],
                ]);
            }

            $order = Order::create([
                'invoice_no' => 'INV-' . now()->format('ymdHis') . random_int(100, 999),
                'user_id' => $request->user()->id,
                'cashier_name' => $request->user()->name,
                'total' => $total,
                'cash_received' => $data['cash_received'],
                'change_due' => round($data['cash_received'] - $total, 2),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'price' => $line['product']->price,
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            return $order->load('items');
        });

        return response()->json($order, 201);
    }

}