@extends('layout')

@section('content')
    <div class="container mt-4">
        <div class="text-center mb-5">
            <h1>Welcome to Our Store</h1>
            <p class="text-muted">Browse our latest products below</p>
        </div>

        {{-- সাকসেস বা এরর মেসেজ দেখানোর জন্য --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ $product->image ? asset('images/'.$product->image) : asset('images/default.png') }}"
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-primary font-weight-bold">${{ number_format($product->price, 2) }}</p>
                            <p class="text-muted small">Stock: {{ $product->stock_quantity }}</p>

                            <div class="mt-auto">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary w-100 mb-2">View Details</a>

                                @auth
                                    {{-- সংশোধিত ফর্ম: এখানে $product->id রাউটে পাঠানো হয়েছে --}}
                                    <form action="{{ route('cart.store', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="number" name="quantity" value="1" min="1" class="form-control mb-2" required>
                                        <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-success w-100">Login to Buy</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No products available right now.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
