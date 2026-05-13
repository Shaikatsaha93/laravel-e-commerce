@extends('layout')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm p-4">
            <div class="row">
                <div class="col-md-5">
                    <img src="{{ $product->image ? asset('images/'.$product->image) : asset('images/default.png') }}"
                         class="img-fluid rounded shadow-sm" alt="{{ $product->name }}">
                </div>
                <div class="col-md-7">
                    <h1 class="display-5">{{ $product->name }}</h1>
                    <h3 class="text-primary mt-3">${{ number_format($product->price, 2) }}</h3>
                    <hr>
                    <p><strong>Category:</strong>
                        <span class="badge bg-info text-dark">{{ $product->category->name ?? 'Uncategorized' }}</span>
                    </p>
                    <p class="mt-4 text-muted">{{ $product->description ?? 'No description available for this product.' }}</p>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Go Back</a>

                        @auth
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-success">Add to Cart</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary">Login to Buy</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
