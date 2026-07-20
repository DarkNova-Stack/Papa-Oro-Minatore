@extends('dashboard.dashboard-layout')

@section('title', 'Books Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Books Manager</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Books Manager</h1>
            <p>Manage all books in the Papa Oro Minatore series.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('books') }}" target="_blank" class="btn-outline">
                <i data-feather="external-link"></i>
                View on Website
            </a>
            <a href="{{ route('admin.books.create') }}" class="btn-gold">
                <i data-feather="plus"></i>
                Add New Book
            </a>
        </div>
    </div>
@endsection

@section('content')

    @if (session('success'))
        <div class="alert mb-4"
            style="background: var(--green-bg); color: var(--green-text); border: 1px solid var(--green); padding: 12px 16px; border-radius: var(--radius-md); font-size: 13px;">
            <i data-feather="check-circle"
                style="width: 16px; height: 16px; vertical-align: middle; margin-right: 6px;"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="content-card">
        <div class="card-header">
            <h5>All Books</h5>

            {{-- FILTER FORM --}}
            <form method="GET" action="{{ route('admin.books.index') }}" class="filter-bar">
                <div class="search-input" style="position: relative; flex: 1; max-width: 500px;">
                    <input
                        type="text"
                        id="book-search-input"
                        placeholder="Search books..."
                        autocomplete="off"
                        style="width: 100%; padding: 12px 16px 12px 44px; font-size: 14px;"
                    />
                    <i data-feather="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light); width: 18px; height: 18px;"></i>
                    {{-- SEARCH DROPDOWN --}}
                    <div id="book-dropdown" class="search-dropdown-modern" style="display: none;"></div>
                </div>
                <select name="status" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="coming_soon" {{ request('status') == 'coming_soon' ? 'selected' : '' }}>Coming Soon</option>
                </select>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Short Description</th>
                            <th>Long Description</th>
                            <th>Age Range</th>
                            <th>Status</th>
                            <th>Buy Link</th>
                            <th>Themes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            @php
                                $themes = is_array($book->themes)
                                    ? $book->themes
                                    : json_decode($book->themes, true) ?? [];
                            @endphp
                            <tr id="book-row-{{ $book->id }}" style="border-top: 1px solid #e5e7eb; transition: background 0.3s;">
                                <td>{{ $book->book_number }}</td>
                                <td>
                                    <div class="item-thumb">
                                        @if ($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                                alt="{{ $book->title }}"
                                                class="dash-clickable-img"
                                                style="width: 48px; height: 64px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border);"
                                                onclick="openModal('{{ asset('storage/' . $book->cover_image) }}', '{{ $book->title }}')" />
                                        @else
                                            <img src="https://placehold.co/48x64/d4af37/ffffff?text={{ strtoupper(substr($book->title, 0, 1)) }}"
                                                alt="{{ $book->title }}" style="border-radius: 6px;" />
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="item-title" style="font-weight: 600; color: var(--text);">
                                        {{ $book->title }}</div>
                                </td>
                                <td>{{ $book->subtitle ?? '-' }}</td>
                                <td>
                                    <span
                                        style="display: inline-block; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12px; color: var(--text-light);"
                                        title="{{ $book->short_description }}">
                                        {{ $book->short_description }}
                                    </span>
                                </td>
                                <td>
                                    @if ($book->description)
                                        <span
                                            style="display: inline-block; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12px; color: var(--text-light);"
                                            title="{{ $book->description }}">
                                            {{ $book->description }}
                                        </span>
                                    @else
                                        <span style="font-size: 12px; color: var(--text-light);">-</span>
                                    @endif
                                </td>
                                <td>{{ $book->age_range ?? '-' }}</td>
                                <td>
                                    @if ($book->status == 'available')
                                        <span class="badge-status badge-green">Available</span>
                                    @else
                                        <span class="badge-status badge-yellow">Coming Soon</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($book->buy_link)
                                        <a href="{{ $book->buy_link }}" target="_blank"
                                            style="font-size: 12px; color: var(--gold); text-decoration: none;">
                                            <i data-feather="external-link"
                                                style="width: 12px; height: 12px; vertical-align: middle;"></i>
                                            Link
                                        </a>
                                    @else
                                        <span style="font-size: 12px; color: var(--text-light);">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px; max-width: 140px;">
                                        @foreach (array_slice($themes, 0, 3) as $theme)
                                            <span
                                                style="font-size: 10px; background: rgba(255,211,63,.08); border: 1px solid rgba(255,211,63,.15); color: var(--gold); padding: 2px 8px; border-radius: 50px;">{{ $theme }}</span>
                                        @endforeach
                                        @if (count($themes) > 3)
                                            <span
                                                style="font-size: 10px; color: var(--text-light);">+{{ count($themes) - 3 }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.books.edit', $book) }}" class="action-btn edit"
                                            title="Edit">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <a href="{{ route('books.show', $book) }}" target="_blank" class="action-btn view"
                                            title="View">
                                            <i data-feather="eye"></i>
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this book?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="action-btn delete" title="Delete" type="submit">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center" style="padding: 40px; color: var(--text-light);">
                                    <i data-feather="book"
                                        style="width: 32px; height: 32px; margin-bottom: 12px; opacity: 0.4;"></i>
                                    <p style="margin: 0; font-size: 14px;">
                                        @if (request('search') || request('status'))
                                            No books match your filters. <a href="{{ route('admin.books.index') }}">Clear
                                                filters</a>
                                        @else
                                            No books found. <a href="{{ route('admin.books.create') }}">Add your first
                                                book!</a>
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- DYNAMIC PAGINATION --}}
            <div class="table-footer">
                <span>Showing {{ $books->firstItem() ?? 0 }} to {{ $books->lastItem() ?? 0 }} of {{ $books->total() }}
                    book{{ $books->total() !== 1 ? 's' : '' }}</span>
                <nav>
                    {{ $books->links() }}
                </nav>
            </div>
        </div>
    </div>

    {{-- IMAGE MODAL --}}
    <div id="bookModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="bookModalImg" src="" alt="">
        <p id="bookModalTitle" style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
    </div>

@endsection

@push('scripts')
<script>
    if (typeof feather !== 'undefined') feather.replace();

    // Search Dropdown - scrolls to row in current table
    const bookSearch = document.getElementById('book-search-input');
    const bookDropdown = document.getElementById('book-dropdown');
    let bookTimeout;

    bookSearch.addEventListener('input', function() {
        clearTimeout(bookTimeout);
        const query = this.value.trim();
        if (query.length < 2) {
            bookDropdown.style.display = 'none';
            return;
        }
        bookTimeout = setTimeout(() => {
            fetch('/books/search-ajax?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        bookDropdown.innerHTML = '<div class="no-results">No books found</div>';
                        bookDropdown.style.display = 'block';
                        return;
                    }
                    bookDropdown.innerHTML = data.map(book => `
                        <div class="search-result-item" style="padding: 14px 18px; cursor: pointer;"
                            onclick="scrollToRow('book-row-${book.id}')">
                            <div class="result-cover" style="width: 44px; height: 60px; border-radius: 6px;">
                                ${book.cover_image ? `<img src="/storage/${book.cover_image}" style="width:100%;height:100%;object-fit:cover;border-radius:6px;" onclick="event.stopPropagation(); openModal('/storage/${book.cover_image}', '${book.title.replace(/'/g, "\'")}')">` : `<span style="font-size:14px;">${book.title.charAt(0).toUpperCase()}</span>`}
                            </div>
                            <div class="result-info" style="margin-left: 14px;">
                                <p class="result-title" style="font-size: 14px;">${book.title}</p>
                                <p class="result-author" style="font-size: 13px;">${book.author || ''}</p>
                            </div>
                            <span style="font-size: 13px; color: var(--gold); font-weight: 600;">Book #${book.book_number || book.id}</span>
                        </div>
                    `).join('');
                    bookDropdown.style.display = 'block';
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!bookSearch.contains(e.target) && !bookDropdown.contains(e.target)) {
            bookDropdown.style.display = 'none';
        }
    });

    function scrollToRow(rowId) {
        bookDropdown.style.display = 'none';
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
            alert('Book not found on this page. Try changing the page or filters.');
        }
    }

    // Image Modal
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
