@extends('layouts.layout-admin')

@section('title', 'Admin - Update Subscription Plan')

@section('content')
<h1 class="mt-4">Update Subscription Plan</h1>

<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">Update Subscription Plan</li>
</ol>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Information Subscription Plan</h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('plans.update', $plan->id) }}" novalidate>
                    @csrf

                    <div class="row g-3">

                        {{-- TÊN GÓI --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    name="name"
                                    value="{{ old('name', $plan->name) }}"
                                    placeholder="Name"
                                >
                                <label>Name</label>

                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- GIÁ --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="number"
                                    class="form-control @error('price') is-invalid @enderror"
                                    name="price"
                                    value="{{ old('price', $plan->price) }}"
                                    placeholder="Price"
                                >
                                <label>Price</label>

                                @error('price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- GIỚI HẠN CỬA HÀNG --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="number"
                                    class="form-control @error('locator_limit') is-invalid @enderror"
                                    name="locator_limit"
                                    value="{{ old('locator_limit', $plan->locator_limit) }}"
                                    placeholder="Store Limit"
                                >
                                <label>Store Limit</label>

                                @error('locator_limit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- SỐ NGÀY --}}
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input 
                                    type="number"
                                    class="form-control @error('duration_days') is-invalid @enderror"
                                    name="duration_days"
                                    value="{{ old('duration_days', $plan->duration_days) }}"
                                    placeholder="Duration Days"
                                >
                                <label>Duration Days</label>

                                @error('duration_days')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- KÍCH HOẠT --}}
                        <div class="col-md-3">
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
                        <a href="{{ route('plans.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Subscription Plan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
@endsection