@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0">Manage Categories</h4>
                </div>
                <div class="card-body">

                    {{-- ১. সাকসেস মেসেজ --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{-- ২. ভ্যালিডেশন এরর মেসেজ --}}
                    @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <form action="{{ route('categories.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="name" class="form-control" placeholder="New category name" required>
                            <button class="btn btn-primary" type="submit">Add Category</button>
                        </div>
                    </form>

                    <ul class="list-group">
                        @forelse($categories as $category)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <strong>{{ $category->name }}</strong>
                                <span class="badge bg-secondary rounded-pill">{{ $category->slug }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center">No categories found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
