@extends('layout')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
            <h4 class="mb-0">Product List</h4>
            @auth
                <a href="{{ route('products.create') }}" class="btn btn-primary">Add New Product</a>
            @endauth
        </div>

        <div class="card-body">
            {{-- সার্চ ও ফিল্টার ফর্ম --}}
            <form action="{{ route('products.index') }}" method="GET" id="filterForm" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Search products by name..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="category_id" class="form-select" onchange="document.getElementById('filterForm').submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex">
                        <select name="per_page" class="form-select w-auto me-2" onchange="document.getElementById('filterForm').submit()">
                            <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                        </select>
                        <button class="btn btn-primary" type="submit">Search</button>
                        @if(request('search') || request('category_id'))
                            <a href="{{ route('products.index') }}" class="btn btn-outline-danger ms-2">Clear</a>
                        @endif
                    </div>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th> <th width="200px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <img src="{{ $product->image ? asset('images/'.$product->image) : asset('images/default.png') }}"
                                 class="rounded shadow-sm" width="60" height="60" style="object-fit: cover;">
                        </td>
                        <td><strong>{{ $product->name }}</strong></td>

                        <td>
                            @if($product->category)
                                <span class="badge bg-info text-dark">{{ $product->category->name }}</span>
                            @else
                                <span class="badge bg-warning text-dark">Uncategorized</span>
                            @endif
                        </td>

                        <td>${{ number_format($product->price, 2) }}</td>

                        {{-- স্টক কোয়ান্টিটি এবং অ্যালার্ট লজিক --}}
                        <td>
                            <strong>{{ $product->stock_quantity }}</strong>
                            @if($product->stock_quantity < 5)
                                <span class="badge bg-danger ms-2">Low Stock!</span>
                            @endif
                        </td>

                        <td>
                            @auth
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-info text-white shadow-sm">Edit</a>

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted small">Login to manage</span>
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No products found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {!! $products->appends([
            'search' => request('search'),
            'per_page' => request('per_page'),
            'category_id' => request('category_id')
        ])->links() !!}
    </div>
@endsection
