<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // কোন অর্ডারের অংশ তা নির্দেশ করছে
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            // কোন প্রোডাক্টটি অর্ডার করা হয়েছে
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity'); // কতটি অর্ডার করা হয়েছে
            $table->decimal('price', 10, 2); // অর্ডার করার সময় প্রোডাক্টের দাম
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
