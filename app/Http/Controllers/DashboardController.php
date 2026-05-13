<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // মোট প্রোডাক্ট সংখ্যা
        $totalProducts = Product::count();

        // ক্যাটাগরি অনুযায়ী প্রোডাক্টের সংখ্যা (Chart Data)
        $categoryData = Category::withCount('products')->get();

        // সর্বশেষ ৫টি প্রোডাক্ট
        $recentProducts = Product::latest()->take(5)->get();

        return view('dashboard', compact('totalProducts', 'categoryData', 'recentProducts'));
    }
}
