@extends('layouts.layout-admin')

@section('title', 'Admin - List User')

@section('content')
    <h1 class="mt-4">List User</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">List User</li>
    </ol>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            List User
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Subscription Plan</th>
                        <th>Expiry Date</th>
                        <th>Data key</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->plan->name }}</td>
                            <td>{{ $user->plan_expires_at?->format('d/m/Y') ?? 'N/A' }}</td>
                            <td>{{ $user->embed_key }}</td>
                            <td>{{ $user->is_active ? 'Activate' : 'Deactivate' }}</td>
                            {{-- ACTIONS --}}
                            <td>
                                <a href="{{ route('users.update', $user->id) }}" class="btn btn-sm btn-success">
                                    Update
                                </a>

                                <form method="POST" action="{{ route('users.delete', $user->id) }}" style="display:inline-block" onsubmit="return confirm('Bạn chắc chắn muốn xoá?')">
                                    @csrf

                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection