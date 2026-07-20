@extends('dashboard.dashboard-layout')

@section('title', 'Digital Products Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Digital Products</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Digital Products Manager</h1>
            <p>Manage all digital products like coloring pages, activities, and worksheets.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('shop') }}" target="_blank" class="btn-outline">
                <i data-feather="external-link"></i> View on Website
            </a>
            <a href="{{ route('admin.digital-products.create') }}" class="btn-gold">
                <i data-feather="plus"></i> Add New Product
            </a>
        </div>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert mb-4"
            style="background: var(--green-bg); color: var(--green-text); border: 1px solid var(--green); padding: 12px 16px; border-radius: var(--radius-md); font-size: 13px;">
            <i data-feather="check-circle" style="width: 16px; height: 16px; vertical-align: middle; margin-right: 6px;"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="content-card">
        <div class="card-header">
            <h5>All Digital Products</h5>
            <form method="GET" action="{{ route('admin.digital-products.index') }}" class="filter-bar">
                <div class="search-input" style="position: relative; flex: 1; max-width: 500px;">
                    <input
                        type="text"
                        id="prod-search-input"
                        placeholder="Search products..."
                        autocomplete="off"
                        style="width: 100%; padding: 12px 16px 12px 44px; font-size: 14px;"
                    />
                    <i data-feather="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light); width: 18px; height: 18px;"></i>
                    {{-- SEARCH DROPDOWN --}}
                    <div id="prod-dropdown" class="search-dropdown-modern" style="display: none;"></div>
                </div>
                <select name="category" onchange="this.form.submit()">
                    <option value="all" {{ request('category') == 'all' ? 'selected' : '' }}>All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                            {{ $cat->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Preview</th>
                            <th>Product Title</th>
                            <th>Category</th>
                            <th>Related Book</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr id="prod-row-{{ $product->id }}" style="border-top: 1px solid #e5e7eb; transition: background 0.3s;">
                                <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                                <td>
                                    @if ($product->preview_image)
                                        <div class="item-thumb"
                                            style="border-radius:6px; width:48px; height:48px; overflow:hidden; cursor:pointer;"
                                            onclick="openModal('{{ asset('storage/' . $product->preview_image) }}', '{{ $product->title }}')">
                                            <img src="{{ asset('storage/' . $product->preview_image) }}"
                                                style="width:100%; height:100%; object-fit:cover;" alt="{{ $product->title }}">
                                        </div>
                                    @else
                                        @php
                                            $color1 = substr(md5($product->title), 0, 6);
                                            $color2 = substr(md5($product->title . 'x'), 0, 6);
                                        @endphp
                                        <div class="item-thumb"
                                            style="background: linear-gradient(135deg, #{{ $color1 }}, #{{ $color2 }}); border-radius:6px; width:48px; height:48px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px;">
                                            {{ strtoupper(substr($product->title, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="item-info">
                                        <div class="item-details">
                                            <div class="item-title">{{ $product->title }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($product->activity)
                                        <span class="category-tag purple">{{ $product->activity->name }}</span>
                                    @else
                                        <span style="color:var(--text-light)">—</span>
                                    @endif
                                </td>
                                <td>{{ $product->book ? $product->book->title . ' (Book ' . $product->book->book_number . ')' : '—' }}
                                </td>
                                <td><span class="price-display">${{ number_format($product->price, 2) }}</span></td>
                                <td>
                                    <span class="star-icon {{ $product->featured ? 'filled' : 'empty' }}"
                                        onclick="toggleFeatured({{ $product->id }}, this)" style="cursor:pointer;">
                                        <i data-feather="star"></i>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.digital-products.edit', $product) }}"
                                            class="action-btn edit" title="Edit">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <a href="{{ route('shop') }}" target="_blank" class="action-btn view"
                                            title="View">
                                            <i data-feather="eye"></i>
                                        </a>
                                        <form action="{{ route('admin.digital-products.destroy', $product) }}"
                                            method="POST" style="display:inline;"
                                            onsubmit="return confirm('Delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete" title="Delete"
                                                style="background:none;border:none;padding:0;cursor:pointer;color:inherit;">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center" style="padding: 40px; color: var(--text-light);">
                                    <i data-feather="shopping-bag" style="width: 32px; height: 32px; margin-bottom: 12px; opacity: 0.4;"></i>
                                    <p style="margin: 0; font-size: 14px;">
                                        @if (request('search') || request('category'))
                                            No products match your filters. <a href="{{ route('admin.digital-products.index') }}">Clear filters</a>
                                        @else
                                            No products found. <a href="{{ route('admin.digital-products.create') }}">Add your first product!</a>
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span>Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of
                    {{ $products->total() }} products</span>
                <nav>{{ $products->links() }}</nav>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="prodModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="prodModalImg" src="" alt="">
        <p id="prodModalTitle" style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
    </div>

@endsection

@push('scripts')
<script>
    if (typeof feather !== 'undefined') feather.replace();

    // Search Dropdown - scrolls to row in current table
    const prodSearch = document.getElementById('prod-search-input');
    const prodDropdown = document.getElementById('prod-dropdown');
    let prodTimeout;

    prodSearch.addEventListener('input', function() {
        clearTimeout(prodTimeout);
        const query = this.value.trim();
        if (query.length < 2) {
            prodDropdown.style.display = 'none';
            return;
        }
        prodTimeout = setTimeout(() => {
            fetch('/dashboard-digital-products/search-ajax?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        prodDropdown.innerHTML = '<div class="no-results">No products found</div>';
                        prodDropdown.style.display = 'block';
                        return;
                    }
                    prodDropdown.innerHTML = data.map(prod => `
                        <div class="search-result-item" style="padding: 14px 18px; cursor: pointer;"
                            onclick="scrollToRow('prod-row-${prod.id}')">
                            <div class="result-cover" style="width: 44px; height: 44px; border-radius: 6px;">
                                ${prod.preview_image ? `<img src="/storage/${prod.preview_image}" style="width:100%;height:100%;object-fit:cover;border-radius:6px;" onclick="event.stopPropagation(); openModal('/storage/${prod.preview_image}', '${prod.title.replace(/'/g, "\'")}')">` : `<span style="font-size:14px;">${prod.title.charAt(0).toUpperCase()}</span>`}
                            </div>
                            <div class="result-info" style="margin-left: 14px;">
                                <p class="result-title" style="font-size: 14px;">${prod.title}</p>
                                <p class="result-author" style="font-size: 13px;">${prod.activity ? prod.activity.name : ''}</p>
                            </div>
                            <span style="font-size: 13px; color: var(--gold); font-weight: 600;">$${parseFloat(prod.price).toFixed(2)}</span>
                        </div>
                    `).join('');
                    prodDropdown.style.display = 'block';
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!prodSearch.contains(e.target) && !prodDropdown.contains(e.target)) {
            prodDropdown.style.display = 'none';
        }
    });

    function scrollToRow(rowId) {
        prodDropdown.style.display = 'none';
        const row = document.getElementById(rowId);
        if (row) {
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            row.style.background = 'rgba(47, 166, 210, 0.15)';
            row.style.borderLeft = '3px solid var(--gold)';
            setTimeout(() => {
                row.style.background = '';
                row.style.borderLeft = '';
            }, 2500);
        } else {
            alert('Product not found on this page. Try changing the page or filters.');
        }
    }

    function toggleFeatured(id, el) {
        fetch(`/dashboard-digital-products/${id}/toggle-featured`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(r => r.json())
        .then(data => {
            el.classList.toggle('filled', data.featured);
            el.classList.toggle('empty', !data.featured);
        });
    }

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
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
</script>
@endpush
