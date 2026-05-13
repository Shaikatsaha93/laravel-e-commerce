<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        // ১. স্টক চেক
        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Not enough stock available! Only ' . $product->stock_quantity . ' left.');
        }

        // ২. কার্ট চেক (প্রোডাক্টটি আগে থেকে কার্টে আছে কি না)
        $cartItem = Cart::where('user_id', Auth::id())->where('product_id', $product->id)->first();

        if ($cartItem) {
            // যদি থাকে তবে শুধু কোয়ান্টিটি আপডেট করো
            $newQuantity = $cartItem->quantity + $request->quantity;

            // নতুন কোয়ান্টিটি কি স্টকের চেয়ে বেশি?
            if ($newQuantity > $product->stock_quantity) {
                return back()->with('error', 'Cannot add more, exceeding stock limit!');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // যদি না থাকে তবে নতুন এন্ট্রি করো
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity
            ]);
        }

        return back()->with('success', 'Added to cart successfully!');
    }

    public function destroy($id)
    {
        Cart::where('user_id', Auth::id())->where('id', $id)->delete();
        return back()->with('success', 'Item removed!');
    }
}
