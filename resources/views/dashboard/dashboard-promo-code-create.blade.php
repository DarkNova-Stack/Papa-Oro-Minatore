@extends('dashboard.dashboard-layout')

@section('title', 'Add Promo Code')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.promo-codes.index') }}">Promo Codes</a></li>
    <li class="breadcrumb-item active">Add New</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Add Promo Code</h1>
            <p>Create a new discount code.</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.promo-codes.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Promo Code</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code') }}" placeholder="e.g., SUMMER25" required>
                        @error('code')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Discount (%)</label>
                        <input type="number" name="discount" step="0.01" min="0" max="100"
                               class="form-control @error('discount') is-invalid @enderror"
                               value="{{ old('discount') }}" placeholder="e.g., 25" required>
                        @error('discount')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Max Usage</label>
                        <input type="number" name="max_usage" min="0"
                               class="form-control @error('max_usage') is-invalid @enderror"
                               value="{{ old('max_usage') }}" placeholder="Put 0 for unlimited" required>
                        @error('max_usage')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Expires At</label>
                        <input type="date" name="expires_at"
                               class="form-control @error('expires_at') is-invalid @enderror"
                               value="{{ old('expires_at') }}" required>
                        @error('expires_at')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn-gold">Create Promo Code</button>
                    <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
