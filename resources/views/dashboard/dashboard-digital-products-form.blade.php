@extends('dashboard.dashboard-layout')

@section('title', isset($digitalProduct) ? 'Edit Product' : 'Add New Product')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.digital-products.index') }}">Digital Products</a></li>
    <li class="breadcrumb-item active">{{ isset($digitalProduct) ? 'Edit Product' : 'Add New Product' }}</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>{{ isset($digitalProduct) ? 'Edit Product' : 'Add New Product' }}</h1>
            <p>{{ isset($digitalProduct) ? 'Update product details.' : 'Create a new digital product.' }}</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.digital-products.index') }}" class="btn-outline">
                <i data-feather="arrow-left"></i> Back to Products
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
            <h5>Product Details</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST"
                action="{{ isset($digitalProduct) ? route('admin.digital-products.update', $digitalProduct) : route('admin.digital-products.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if (isset($digitalProduct))
                    @method('PUT')
                @endif

                <div class="row g-4">
                    <!-- Product Title -->
                    <div class="col-md-6">
                        <label class="form-label">Product Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $digitalProduct->title ?? '') }}" placeholder="Enter product title">
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-6">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="activity_id" class="form-select @error('activity_id') is-invalid @enderror">
                            <option value="">Select category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('activity_id', $digitalProduct->activity_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('activity_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Related Book -->
                    <div class="col-md-6">
                        <label class="form-label">Related Book <span class="text-danger">*</span></label>
                        <select name="book_id" class="form-select @error('book_id') is-invalid @enderror">
                            <option value="">Select a book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ old('book_id', $digitalProduct->book_id ?? '') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} (Book {{ $book->book_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="col-md-6">
                        <label class="form-label">Price <span class="text-danger">*</span></label>
                        <div style="position: relative">
                            <span
                                style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 14px; font-weight: 600; color: var(--text-medium);">$</span>
                            <input type="number" step="0.01" min="0.51" name="price" id="priceInput"
                                class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', $digitalProduct->price ?? '0.99') }}" placeholder="0.99"
                                style="padding-left: 28px" required>
                        </div>
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="price-live-error" style="color: #dc3545; font-size: 12px; margin-top: 4px; display: none;">
                            Price must be at least $0.51
                        </div>
                    </div>

                    <!-- Preview Image -->
                    <div class="col-md-4">
                        <label class="form-label">Preview Image <span class="text-danger">*</span></label>
                        @if (isset($digitalProduct) && $digitalProduct->preview_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $digitalProduct->preview_image) }}"
                                    class="dash-clickable-img"
                                    style="width:60px;height:60px;object-fit:cover;border-radius:8px;cursor:pointer;"
                                    onclick="openModal('{{ asset('storage/' . $digitalProduct->preview_image) }}', '{{ $digitalProduct->title }}')"
                                    alt="Preview">
                                <p class="mt-1 mb-0" style="font-size:12px;color:var(--text-light);">Click to view. Upload
                                    new to replace.</p>
                            </div>
                        @endif
                        <input type="file" name="preview_image"
                            class="form-control @error('preview_image') is-invalid @enderror"
                            accept="image/png,image/jpeg,image/webp">
                        @error('preview_image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sample Preview -->
                    <div class="col-md-4">
                        <label class="form-label">Sample Preview <span class="text-danger">*</span></label>
                        @if (isset($digitalProduct) && $digitalProduct->sample_file)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $digitalProduct->sample_file) }}" target="_blank"
                                    style="font-size:12px;color:var(--orange);">View current sample</a>
                            </div>
                        @endif
                        <input type="file" name="sample_file"
                            class="form-control @error('sample_file') is-invalid @enderror"
                            accept="image/png,image/jpeg,application/pdf">
                        @error('sample_file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Digital File -->
                    <div class="col-md-4">
                        <label class="form-label">Digital File <span class="text-danger">*</span></label>
                        @if (isset($digitalProduct) && $digitalProduct->digital_file)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $digitalProduct->digital_file) }}" target="_blank"
                                    style="font-size:12px;color:var(--orange);">View current file</a>
                            </div>
                        @endif
                        <input type="file" name="digital_file"
                            class="form-control @error('digital_file') is-invalid @enderror" accept="application/pdf">
                        @error('digital_file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tags -->
                    <div class="col-md-6">
                        <label class="form-label">Tags <span class="text-danger">*</span></label>
                        <input type="text" name="tags" class="form-control @error('tags') is-invalid @enderror"
                            value="{{ old('tags', $digitalProduct->tags ?? '') }}"
                            placeholder="e.g., coloring, adventure, river">
                        @error('tags')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Download Limit -->
                    <div class="col-md-6">
                        <label class="form-label">Download Limit <span class="text-danger">*</span></label>
                        <input type="number" name="download_limit"
                            class="form-control @error('download_limit') is-invalid @enderror"
                            value="{{ old('download_limit', $digitalProduct->download_limit ?? '0') }}"
                            placeholder="0 for unlimited">
                        @error('download_limit')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Featured Toggle -->
                    <div class="col-md-6">
                        <label class="form-label">Featured Product</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="featured" value="1"
                                {{ old('featured', $digitalProduct->featured ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" style="font-size:13px;color:var(--text-medium);">Mark as
                                featured</label>
                        </div>
                    </div>

                    <!-- Cart Enabled Toggle -->
                    <div class="col-md-6">
                        <label class="form-label">Add to Cart Enabled</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="cart_enabled" value="1"
                                {{ old('cart_enabled', $digitalProduct->cart_enabled ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" style="font-size:13px;color:var(--text-medium);">Allow
                                customers to add to cart</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-5 pt-3 border-top">
                    <a href="{{ route('admin.digital-products.index') }}" class="btn-outline">Cancel</a>
                    <button type="submit"
                        class="btn-gold">{{ isset($digitalProduct) ? 'Update Product' : 'Save Product' }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="prodModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="prodModalImg" src="" alt="">
        <p id="prodModalTitle"
            style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
    </div>

@endsection

@push('scripts')
    <script>
        if (typeof feather !== 'undefined') feather.replace();

        // Image modal
        function openModal(src, title) {
            document.getElementById('prodModalImg').src = src;
            document.getElementById('prodModalTitle').textContent = title || '';
            document.getElementById('prodModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('prodModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        // ===== PRICE VALIDATION =====
        (function() {
            const priceInput = document.getElementById('priceInput');
            const liveError = document.getElementById('price-live-error');
            const form = priceInput.closest('form');

            function checkPrice() {
                const val = parseFloat(priceInput.value);
                const isValid = !isNaN(val) && val >= 0.51;

                if (!isValid && priceInput.value !== '') {
                    priceInput.classList.add('is-invalid');
                    liveError.style.display = 'block';
                    return false;
                } else {
                    priceInput.classList.remove('is-invalid');
                    liveError.style.display = 'none';
                    return true;
                }
            }

            // Check on every keystroke/change
            priceInput.addEventListener('input', checkPrice);
            priceInput.addEventListener('blur', checkPrice);

            // Block form submission if invalid
            form.addEventListener('submit', function(e) {
                if (!checkPrice()) {
                    e.preventDefault();
                    e.stopPropagation();
                    priceInput.focus();
                    priceInput.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return false;
                }
            });
        })();
    </script>
@endpush
