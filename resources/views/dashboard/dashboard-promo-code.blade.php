@extends('dashboard.dashboard-layout')

@section('title', 'Promo Codes')

@section('breadcrumb')
    <li class="breadcrumb-item active">Promo Codes</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Promo Codes</h1>
            <p>Manage discount codes for your store.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.promo-codes.create') }}" class="btn-gold" style="text-decoration: none;">
                <i data-feather="plus"></i>
                Add New Promo Code
            </a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Promo Code</th>
                            <th>Discount</th>
                            <th>Status</th>
                            <th>Usage</th>
                            <th>Expires</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promoCodes as $code)
                            <tr>
                                <td>#{{ $code->id }}</td>
                                <td><span class="badge bg-dark">{{ $code->code }}</span></td>
                                <td>{{ $code->discount }}%</td>
                                <td>
                                    @if($code->isValid())
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $code->usage_count }} {{ $code->max_usage ? '/ '.$code->max_usage : '' }}</td>
                                <td>{{ $code->expires_at ? $code->expires_at->format('M d, Y') : 'Never' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.promo-codes.edit', $code) }}" class="btn btn-sm btn-outline-primary me-1">
                                        <i data-feather="edit-2" style="width:14px;height:14px;"></i>
                                    </a>
                                    <form action="{{ route('admin.promo-codes.destroy', $code) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this promo code?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i data-feather="trash-2" style="width:14px;height:14px;"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No promo codes found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
