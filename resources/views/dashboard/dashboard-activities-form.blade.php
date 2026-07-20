@extends('dashboard.dashboard-layout')

@section('title', isset($activity) ? 'Edit Activity' : 'Add New Category')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.activities.index') }}">Activities Manager</a></li>
<li class="breadcrumb-item active">{{ isset($activity) ? 'Edit Activity' : 'Add New Category' }}</li>
@endsection

@section('page-header')
<div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div class="page-header-info">
        <h1>{{ isset($activity) ? 'Edit Activity' : 'Add New Category' }}</h1>
        <p>{{ isset($activity) ? 'Update activity details.' : 'Create a new activity category.' }}</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('admin.activities.index') }}" class="btn-outline">
            <i data-feather="arrow-left"></i> Back to Activities
        </a>
    </div>
</div>
@endsection

@section('content')

@if ($errors->any())
    <div class="alert mb-4" style="background: var(--red-bg); color: var(--red-text); border: 1px solid var(--red); padding: 12px 16px; border-radius: var(--radius-md); font-size: 13px;">
        <i data-feather="alert-circle" style="width: 16px; height: 16px; vertical-align: middle; margin-right: 6px;"></i>
        Please fix the errors below.
    </div>
@endif

<div class="content-card">
    <div class="card-header">
        <h5>Category Details</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ isset($activity) ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @if(isset($activity))
                @method('PUT')
            @endif

            <div class="row g-4">
                <!-- Category Name -->
                <div class="col-md-6">
                    <label class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $activity->name ?? '') }}" placeholder="Enter category name">
                    @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <!-- Display Order -->
                <div class="col-md-6">
                    <label class="form-label">Display Order <span class="text-danger">*</span></label>
                    <input type="number" name="display_order"
                        class="form-control @error('display_order') is-invalid @enderror"
                        value="{{ old('display_order', $activity->display_order ?? 0) }}" placeholder="1">
                    @error('display_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status-select" class="form-select @error('status') is-invalid @enderror">
                        <option value="active" {{ old('status', $activity->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="coming_soon" {{ old('status', $activity->status ?? 'coming_soon') == 'coming_soon' ? 'selected' : '' }}>Coming Soon</option>
                    </select>
                    @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <!-- Image -->
                <div class="col-md-6">
                    <label class="form-label">
                        Category Image
                        <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                    </label>

                    @if(isset($activity) && $activity->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $activity->image) }}"
                                class="dash-clickable-img"
                                style="width:80px;height:80px;object-fit:cover;border-radius:8px;cursor:pointer;"
                                onclick="openModal('{{ asset('storage/' . $activity->image) }}', '{{ $activity->name }}')"
                                alt="Current image">
                            <p class="mt-1 mb-0" style="font-size:12px;color:var(--text-light);">Current image. Click to view. Upload new to replace.</p>
                        </div>
                    @endif

                    <input type="file" name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept="image/png,image/jpeg,image/webp">
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <!-- Short Description -->
                <div class="col-12">
                    <label class="form-label">
                        Short Description
                        <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                    </label>
                    <input type="text" name="short_description"
                        class="form-control @error('short_description') is-invalid @enderror"
                        value="{{ old('short_description', $activity->short_description ?? '') }}"
                        placeholder="Brief description for listings">
                    @error('short_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <!-- Full Description -->
                <div class="col-12">
                    <label class="form-label">
                        Full Description
                        <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                    </label>
                    <textarea name="full_description" rows="4" class="form-control @error('full_description') is-invalid @enderror"
                        placeholder="Full description for detail page">{{ old('full_description', $activity->full_description ?? '') }}</textarea>
                    @error('full_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex gap-3 mt-5 pt-3 border-top">
                <a href="{{ route('admin.activities.index') }}" class="btn-outline">Cancel</a>
                <button type="submit" class="btn-gold">{{ isset($activity) ? 'Update Category' : 'Save Category' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Image Modal -->
<div id="actModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
    <span class="dash-modal-close" onclick="closeModal()">&times;</span>
    <img class="dash-modal-img" id="actModalImg" src="" alt="">
    <p id="actModalTitle" style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
</div>

@endsection

@push('scripts')
<script>
    if (typeof feather !== 'undefined') feather.replace();

    function toggleRequiredIndicators() {
        const status = document.getElementById('status-select').value;
        const isActive = status === 'active';

        document.querySelectorAll('[data-required-when="active"]').forEach(function(el) {
            el.style.display = isActive ? 'inline' : 'none';
        });
    }

    document.getElementById('status-select').addEventListener('change', toggleRequiredIndicators);
    toggleRequiredIndicators();

    function openModal(src, title) {
        document.getElementById('actModalImg').src = src;
        document.getElementById('actModalTitle').textContent = title || '';
        document.getElementById('actModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('actModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
