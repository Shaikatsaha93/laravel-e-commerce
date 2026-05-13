@extends('layout')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 text-primary">User Management Panel</h4>
            <span class="badge bg-soft-primary text-dark border">Total Users: {{ $users->count() }}</span>
        </div>

        <div class="card-body">
            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Current Role</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $user->name }}</div>
                                <small class="text-muted small">Joined: {{ $user->created_at->format('M d, Y') }}</small>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger">Admin</span>
                                @else
                                    <span class="badge bg-info text-white">User</span>
                                @endif
                            </td>
                            <td>
                                {{-- Role Change Form --}}
                                <form action="{{ route('users.updateRole', $user->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')

                                    <select name="role" class="form-select form-select-sm" style="width: 130px;">
                                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Set as User</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Set as Admin</option>
                                    </select>

                                    <button type="submit" class="btn btn-sm btn-dark shadow-sm"
                                        {{-- User nije nijer role change korte parbe na security-r jonno --}}
                                        {{ auth()->id() == $user->id ? 'disabled' : '' }}>
                                        Update
                                    </button>
                                </form>
                                @if(auth()->id() == $user->id)
                                    <small class="text-muted x-small italic">You cannot change your own role.</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
