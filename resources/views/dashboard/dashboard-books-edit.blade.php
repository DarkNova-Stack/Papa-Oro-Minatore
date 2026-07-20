@extends('dashboard.dashboard-layout')

@section('title', 'Edit Book')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Books Manager</a></li>
    <li class="breadcrumb-item active">Edit Book</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Edit Book</h1>
            <p>Update details for {{ $book->title }}.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.books.index') }}" class="btn-outline">
                <i data-feather="arrow-left"></i>
                Back to Books
            </a>
            <a href="{{ route('books', $book) }}" target="_blank" class="btn-gold">
                <i data-feather="external-link"></i>
                View on Site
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
            <h5>Book Details</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Book Title -->
                    <div class="col-md-6">
                        <label class="form-label">Book Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $book->title) }}">
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Book Number -->
                    <div class="col-md-6">
                        <label class="form-label">Book Number <span class="text-danger">*</span></label>
                        <input type="number" name="book_number"
                            class="form-control @error('book_number') is-invalid @enderror"
                            value="{{ old('book_number', $book->book_number) }}">
                        @error('book_number')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cover Image -->
                    <div class="col-md-6">
                        <label class="form-label">Cover Image</label>
                        @if ($book->cover_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Current cover"
                                    class="dash-clickable-img"
                                    style="width: 80px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); cursor: pointer;"
                                    onclick="openModal('{{ asset('storage/' . $book->cover_image) }}', '{{ $book->title }}')">
                                <p class="mt-1 mb-0" style="font-size:12px;color:var(--text-light);">Current cover. Click to view. Upload new to replace.</p>
                            </div>
                        @endif
                        <input type="file" name="cover_image"
                            class="form-control @error('cover_image') is-invalid @enderror"
                            accept="image/png,image/jpeg,image/webp">
                        <small class="text-muted" style="font-size: 12px;">Leave empty to keep current image.</small>
                        @error('cover_image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status & Age Range -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status-select" class="form-select @error('status') is-invalid @enderror">
                                <option value="available"
                                    {{ old('status', $book->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="coming_soon"
                                    {{ old('status', $book->status) == 'coming_soon' ? 'selected' : '' }}>Coming Soon
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">
                                Age Range
                                <span class="req-toggle" data-required-when="available"><span class="text-danger">*</span></span>
                            </label>
                            <select name="age_range" class="form-select @error('age_range') is-invalid @enderror">
                                <option value="">-- Select --</option>
                                <option value="3-5" {{ old('age_range', $book->age_range) == '3-5' ? 'selected' : '' }}>
                                    3-5</option>
                                <option value="5-8" {{ old('age_range', $book->age_range) == '5-8' ? 'selected' : '' }}>
                                    5-8</option>
                                <option value="8-12"
                                    {{ old('age_range', $book->age_range) == '8-12' ? 'selected' : '' }}>8-12</option>
                                <option value="All Ages"
                                    {{ old('age_range', $book->age_range) == 'All Ages' ? 'selected' : '' }}>All Ages
                                </option>
                            </select>
                            @error('age_range')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Short Description -->
                    <div class="col-12">
                        <label class="form-label">
                            Short Description
                            <span class="req-toggle" data-required-when="available"><span class="text-danger">*</span></span>
                        </label>
                        <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $book->short_description) }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Long Description -->
                    <div class="col-12">
                        <label class="form-label">
                            Long Description
                            <span class="req-toggle" data-required-when="available"><span class="text-danger">*</span></span>
                        </label>
                        <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buy Link -->
                    <div class="col-md-6">
                        <label class="form-label">
                            Buy Link
                            <span class="req-toggle" data-required-when="available"><span class="text-danger">*</span></span>
                        </label>
                        <input type="url" name="buy_link" class="form-control @error('buy_link') is-invalid @enderror"
                            value="{{ old('buy_link', $book->buy_link) }}" placeholder="https://amazon.com">
                        @error('buy_link')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Themes -->
                    <div class="col-md-6">
                        <label class="form-label">
                            Themes (comma separated)
                            <span class="req-toggle" data-required-when="available"><span class="text-danger">*</span></span>
                        </label>
                        <input type="text" name="themes" class="form-control @error('themes') is-invalid @enderror"
                            value="{{ old('themes', is_array($book->themes) ? implode(', ', $book->themes) : $book->themes) }}"
                            placeholder="Curiosity, Adventure, Wonder">
                        @error('themes')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Subtitle -->
                    <div class="col-12">
                        <label class="form-label">Subtitle <span class="text-danger">*</span></label>
                        <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror"
                            value="{{ old('subtitle', $book->subtitle) }}">
                        @error('subtitle')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-3 mt-5 pt-3 border-top">
                    <a href="{{ route('admin.books.index') }}" class="btn-outline">Cancel</a>
                    <button type="submit" class="btn-gold">Update Book</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="bookModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="bookModalImg" src="" alt="">
        <p id="bookModalTitle" style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
    </div>

@endsection

@push('scripts')
<script>
    if (typeof feather !== 'undefined') feather.replace();

    function toggleRequiredIndicators() {
        const status = document.getElementById('status-select').value;
        const isAvailable = status === 'available';

        document.querySelectorAll('[data-required-when="available"]').forEach(function(el) {
            el.style.display = isAvailable ? 'inline' : 'none';
        });
    }

    document.getElementById('status-select').addEventListener('change', toggleRequiredIndicators);
    toggleRequiredIndicators();

    function openModal(src, title) {
        document.getElementById('bookModalImg').src = src;
        document.getElementById('bookModalTitle').textContent = title || '';
        document.getElementById('bookModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('bookModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
