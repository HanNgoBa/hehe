@extends('layouts.layout-admin')

@section('title', 'Admin - Update User')

@section('content')
<h1 class="mt-4">Update User</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}">Users</a>
    </li>
    <li class="breadcrumb-item active">Update</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Information User</h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf

                    <div class="row g-3">

                        {{-- FULL NAME --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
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
                                    class="form-control bg-light" 
                                    name="email"
                                    value="{{ $user->email }}"
                                    placeholder="Email"
                                    readonly
                                >
                                <label>Email</label>
                            </div>
                        </div>

                        {{-- ROLE --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select 
                                    class="form-select @error('role') is-invalid @enderror"
                                    name="role"
                                >
                                    <option value="{{ \App\Enums\UserRole::ADMINISTRATOR->value }}"
                                        {{ old('role', $user->role instanceof \App\Enums\UserRole ? $user->role->value : $user->role) == \App\Enums\UserRole::ADMINISTRATOR->value ? 'selected' : '' }}>
                                        Administrator
                                    </option>

                                    <option value="{{ \App\Enums\UserRole::SUBSCRIBER->value }}"
                                        {{ old('role', $user->role instanceof \App\Enums\UserRole ? $user->role->value : $user->role) == \App\Enums\UserRole::SUBSCRIBER->value ? 'selected' : '' }}>
                                        Subscriber
                                    </option>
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
                                            {{ old('plan_id', $user->plan_id) == $plan->id ? 'selected' : '' }}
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

                        {{-- EXPITY DATE --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="date"
                                    class="form-control @error('plan_expires_at') is-invalid @enderror"
                                    name="plan_expires_at"
                                    value="{{ old('plan_expires_at', $user->plan_expires_at ? $user->plan_expires_at->format('Y-m-d') : '') }}"
                                    placeholder="Expiry Date"
                                >
                                <label>Expiry Date</label>
                                @error('plan_expires_at')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- EMBED KEY --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{ $user->embed_key }}"
                                    placeholder="Embed Key"
                                    readonly
                                >
                                <label>Embed Key</label>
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
                                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="is_active">
                                    Activate
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update User
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
@endsection