<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     * এই ফিল্ডগুলো ডাটাবেসে সেভ করা যাবে।
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'stock_quantity', // নতুন কলামটি এখানে যুক্ত করা হয়েছে
    ];

    /**
     * Get the category that owns the product.
     * একটি প্রোডাক্ট একটি ক্যাটাগরির অধীনে থাকে।
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
