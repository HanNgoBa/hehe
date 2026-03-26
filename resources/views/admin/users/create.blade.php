@extends('layouts.layout-admin')

@section('title', 'Admin - Add User')

@section('content')
<h1 class="mt-4">Add User</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">Add User</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Information User</h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('users.create') }}" novalidate>
                    @csrf

                    <div class="row g-3">

                        {{-- Full NAME --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Full Name"
                                >
                                <label>Full Name</label>

                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Email"
                                >
                                <label>Email</label>

                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"
                                    placeholder="Password"
                                >
                                <label>Password</label>

                                @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- ROLE ENUM --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select 
                                    class="form-select @error('role') is-invalid @enderror"
                                    name="role"
                                >
                                    <option value="administrator" {{ old('role')=='administrator' ? 'selected' : '' }}>Administrator</option>
                                    <option value="subscriber" {{ old('role')=='subscriber' ? 'selected' : '' }}>Subscriber</option>
                                </select>

                                <label>Role</label>

                                @error('role')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- SUBCSRIPTION PLAN --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select 
                                    class="form-select @error('plan_id') is-invalid @enderror"
                                    name="plan_id"
                                >
                                    @foreach($plans as $plan)
                                        <option 
                                            value="{{ $plan->id }}"
                                            {{ old('plan_id') == $plan->id ? 'selected' : '' }}
                                        >
                                            {{ $plan->name }}
                                        </option>
                                    @endforeach

                                </select>

                                <label>Subscription Plan</label>

                                @error('plan_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- ACTIVE --}}
                        <div class="col-12">
                            <div class="form-check mt-3">
                                <input 
                                    class="form-check-input"
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    id="is_active"
                                    {{ old('is_active', $plan->is_active) ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="is_active">
                                    Activate
                                </label>
                            </div>
                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Add User
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
@endsection