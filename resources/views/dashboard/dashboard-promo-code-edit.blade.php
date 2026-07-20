@extends('dashboard.dashboard-layout')

@section('title', 'Edit Promo Code')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.promo-codes.index') }}">Promo Codes</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Edit Promo Code</h1>
            <p>Update discount code <strong>{{ $promoCode->code }}</strong>.</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.promo-codes.update', $promoCode) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Promo Code</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code', $promoCode->code) }}" required>
                        @error('code')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Discount (%)</label>
                        <input type="number" name="discount" step="0.01" min="0" max="100"
                               class="form-control @error('discount') is-invalid @enderror"
                               value="{{ old('discount', $promoCode->discount) }}" required>
                        @error('discount')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Max Usage</label>
                        <input type="number" name="max_usage" min="0"
                               class="form-control @error('max_usage') is-invalid @enderror"
                               value="{{ old('max_usage', $promoCode->max_usage ?? 0) }}" placeholder="Put 0 for unlimited" required>
                        @error('max_usage')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Expires At</label>
                        <input type="date" name="expires_at"
                               class="form-control @error('expires_at') is-invalid @enderror"
                               value="{{ old('expires_at', $promoCode->expires_at?->format('Y-m-d')) }}" required>
                        @error('expires_at')<<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input"
                                   {{ old('is_active', $promoCode->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn-gold">Update Promo Code</button>
                    <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
