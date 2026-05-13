<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Intervention\Image\Laravel\Facades\Image; // Intervention Image ইমপোর্ট

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show', 'welcome']),
        ];
    }

    public function welcome()
    {
        $products = Product::latest()->paginate(8);
        return view('welcome', compact('products'));
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 5);
        $query = Product::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate($perPage);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'))
            ->with('i', (request()->input('page', 1) - 1) * $perPage);
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $input = $request->all();

        // ইমেজ রিসাইজিং লজিক (Store)
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = date('YmdHis') . "." . $image->getClientOriginalExtension();

            $img = Image::read($image->getRealPath());
            $img->cover(350, 350); // রিসাইজ ও ক্রপ
            $img->save(public_path('images/' . $filename));

            $input['image'] = $filename;
        }

        Product::create($input);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $input = $request->all();

        // ইমেজ রিসাইজিং লজিক (Update)
        if ($request->hasFile('image')) {
            $destinationPath = 'images/';
            if ($product->image && file_exists(public_path($destinationPath . $product->image))) {
                unlink(public_path($destinationPath . $product->image));
            }

            $filename = date('YmdHis') . "." . $request->file('image')->getClientOriginalExtension();
            $img = Image::read($request->file('image')->getRealPath());
            $img->cover(350, 350);
            $img->save(public_path($destinationPath . $filename));

            $input['image'] = $filename;
        } else {
            unset($input['image']);
        }

        $product->update($input);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
