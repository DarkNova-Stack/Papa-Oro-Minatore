@extends('dashboard.dashboard-layout')

@section('title', isset($character) ? 'Edit Character' : 'Add New Character')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.characters.index') }}">Characters Manager</a></li>
    <li class="breadcrumb-item active">{{ isset($character) ? 'Edit Character' : 'Add New Character' }}</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>{{ isset($character) ? 'Edit Character' : 'Add New Character' }}</h1>
            <p>{{ isset($character) ? 'Update character details.' : 'Create a new character for the Papa Oro Minatore series.' }}</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.characters.index') }}" class="btn-outline">
                <i data-feather="arrow-left"></i>
                Back to Characters
            </a>
        </div>
    </div>
@endsection

@section('content')

    @if ($errors->any())
        <div class="alert mb-4"
            style="background: var(--red-bg); color: var(--red-text); border: 1px solid var(--red); padding: 12px 16px; border-radius: var(--radius-md); font-size: 13px;">
            <i data-feather="alert-circle"
                style="width: 16px; height: 16px; vertical-align: middle; margin-right: 6px;"></i>
            Please fix the errors below.
        </div>
    @endif

    <div class="content-card">
        <div class="card-header">
            <h5>Character Details</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ isset($character) ? route('admin.characters.update', $character) : route('admin.characters.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @if(isset($character))
                    @method('PUT')
                @endif

                <div class="row g-4">
                    <!-- Character Name -->
                    <div class="col-md-6">
                        <label class="form-label">Character Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $character->name ?? '') }}" placeholder="Enter character name">
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role / Title -->
                    <div class="col-md-6">
                        <label class="form-label">Role / Title <span class="text-danger">*</span></label>
                        <input type="text" name="role" class="form-control @error('role') is-invalid @enderror"
                            value="{{ old('role', $character->role ?? '') }}" placeholder="e.g., The Gold Miner">
                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Display Order -->
                    <div class="col-md-6">
                        <label class="form-label">Display Order <span class="text-danger">*</span></label>
                        <input type="number" name="display_order"
                            class="form-control @error('display_order') is-invalid @enderror"
                            value="{{ old('display_order', $character->display_order ?? 0) }}"
                            placeholder="1">
                        @error('display_order')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status & Related Book -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status-select" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $character->status ?? '') == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="coming_soon" {{ old('status', $character->status ?? 'coming_soon') == 'coming_soon' ? 'selected' : '' }}>Coming
                                    Soon</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">
                                Related Book
                                <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                            </label>
                            <select name="book_id" class="form-select @error('book_id') is-invalid @enderror">
                                <option value="">Select a book</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id', $character->book_id ?? '') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} (Book {{ $book->book_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Character Image -->
                    <div class="col-md-6">
                        <label class="form-label">
                            Character Image
                            <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                        </label>

                        @if(isset($character) && $character->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $character->image) }}" alt="Current image"
                                    class="dash-clickable-img"
                                    style="width:80px;height:80px;object-fit:cover;border-radius:8px;cursor:pointer;"
                                    onclick="openModal('{{ asset('storage/' . $character->image) }}', '{{ $character->name }}')">
                                <p class="mt-1 mb-0" style="font-size:12px;color:var(--text-light);">Current image. Click to view. Upload new to replace.</p>
                            </div>
                        @endif

                        <input type="file" name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept="image/png,image/jpeg,image/webp">
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Personality Traits -->
                    <div class="col-md-6">
                        <label class="form-label">
                            Personality Traits
                            <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                        </label>
                        <input type="text" name="personality_traits" class="form-control @error('personality_traits') is-invalid @enderror"
                               value="{{ old('personality_traits', $character->personality_traits ?? '') }}"
                               placeholder="e.g., Brave, Kind, Curious">
                        @error('personality_traits')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Short Bio -->
                    <div class="col-12">
                        <label class="form-label">
                            Short Bio
                            <span class="req-toggle" data-required-when="active"><span class="text-danger">*</span></span>
                        </label>
                        <textarea name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror"
                            placeholder="Write a short character bio (max 160 chars)...">{{ old('bio', $character->bio ?? '') }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-3 mt-5 pt-3 border-top">
                    <a href="{{ route('admin.characters.index') }}" class="btn-outline">Cancel</a>
                    <button type="submit" class="btn-gold">{{ isset($character) ? 'Update Character' : 'Save Character' }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="charModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="charModalImg" src="" alt="">
        <p id="charModalTitle" style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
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
        document.getElementById('charModalImg').src = src;
        document.getElementById('charModalTitle').textContent = title || '';
        document.getElementById('charModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('charModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
