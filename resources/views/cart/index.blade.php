@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Your Shopping Cart</h2>
        @if($cartItems->isEmpty())
            <p>Your cart is empty. <a href="{{ route('welcome') }}">Go shopping!</a></p>
        @else
            <table class="table mt-4">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cartItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>${{ number_format($item->product->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="text-end mt-4">
                <h4>Total: ${{ number_format($cartItems->sum(fn($i) => $i->product->price * $i->quantity), 2) }}</h4>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
                </form>
            </div>
        @endif
    </div>
@endsection
