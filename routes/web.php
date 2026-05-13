<?php

use App\Http\Controllers\{
    ProfileController,
    ProductController,
    UserController,
    CategoryController,
    DashboardController,
    CartController,
    OrderController
};
use Illuminate\Support\Facades\Route;

// ১. পাবলিক রুটসমূহ
Route::get('/', [ProductController::class, 'welcome'])->name('welcome');

// ২. প্রোডাক্ট রিসোর্স (create, store, edit, update সবই এখানে আছে)
// 'show' কে এখান থেকে বাদ দিয়ে নিচে আলাদা রাখা হয়েছে যাতে কনফ্লিক্ট না হয়
Route::resource('products', ProductController::class)->except(['destroy', 'show']);

// ৩. নির্দিষ্ট প্রোডাক্ট শো রাউট (এটি রিসোর্সের পরে থাকলে কনফ্লিক্ট করে, তাই এখানে অথবা রিসোর্সের আগে রাখুন)
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// ৪. অ্যাডমিন রুট (Admin Middleware)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// ৫. ড্যাশবোর্ড ও প্রোফাইল
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ৬. কার্ট রুট
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
});

// ৭. চেকআউট রুট
Route::post('/checkout', [OrderController::class, 'store'])->middleware('auth')->name('checkout.store');

require __DIR__.'/auth.php';
