@extends('layouts.layout-admin')

@section('title', 'Admin - List Subscription Plan')

@section('content')
    <h1 class="mt-4">Subscription Plan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Subscription Plan</li>
    </ol>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Subscription Plan
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Store Limit</th>
                        <th>Duration Days</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($plans as $plan)
                        <tr>
                            <td>{{ $plan->name }}</td>
                            <td>{{ $plan->price }}</td>
                            <td>{{ $plan->locator_limit }}</td>
                            <td>{{ $plan->duration_days }}</td>
                            <td>{{ $plan->is_active ? 'Activate' : 'Deactivate' }}</td>
                            {{-- ACTIONS --}}
                            <td>
                                <a href="{{ route('plans.update', $plan->id) }}" class="btn btn-sm btn-success">
                                    Update
                                </a>

                                <form method="POST" action="{{ route('plans.delete', $plan->id) }}" style="display:inline-block" onsubmit="return confirm('Bạn chắc chắn muốn xoá?')">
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