<?php

namespace App\Http\Controllers;

use App\Models\{Order, OrderItem, Cart, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        try {
            DB::transaction(function () use ($cartItems) {
                // ১. অর্ডার তৈরি করা
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total_price' => $cartItems->sum(fn($item) => $item->product->price * $item->quantity),
                    'status' => 'pending'
                ]);

                // ২. অর্ডার আইটেম এবং স্টক আপডেট করা
                foreach ($cartItems as $item) {
                    $product = $item->product;

                    // অতিরিক্ত সুরক্ষা: স্টক চেক করে কমানো
                    if ($product->stock_quantity < $item->quantity) {
                        throw new \Exception("Insufficient stock for product: {$product->name}");
                    }

                    $product->decrement('stock_quantity', $item->quantity);

                    // ৩. অর্ডার আইটেম সেভ করা
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $product->price
                    ]);
                }

                // ৪. কার্ট খালি করা
                Cart::where('user_id', Auth::id())->delete();
            });

            return redirect()->route('profile.edit')->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            // যদি কোনো এরর হয়, তবে আগের অবস্থায় ফিরে যাবে
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }
}
