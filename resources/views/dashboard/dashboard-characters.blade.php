@extends('dashboard.dashboard-layout')

@section('title', 'Characters Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Characters Manager</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Characters Manager</h1>
            <p>Manage all characters in the Papa Oro Minatore series.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('characters') }}" target="_blank" class="btn-outline">
                <i data-feather="external-link"></i>
                View on Website
            </a>
            <a href="{{ route('admin.characters.create') }}" class="btn-gold">
                <i data-feather="plus"></i>
                Add New Character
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
            <h5>All Characters</h5>

            {{-- FILTER FORM --}}
            <form method="GET" action="{{ route('admin.characters.index') }}" class="filter-bar">
                <div class="search-input" style="position: relative; flex: 1; max-width: 500px;">
                    <input
                        type="text"
                        id="char-search-input"
                        placeholder="Search characters..."
                        autocomplete="off"
                        style="width: 100%; padding: 12px 16px 12px 44px; font-size: 14px;"
                    />
                    <i data-feather="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light); width: 18px; height: 18px;"></i>
                    {{-- SEARCH DROPDOWN --}}
                    <div id="char-dropdown" class="search-dropdown-modern" style="display: none;"></div>
                </div>
                <select name="status" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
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
                            <th>Image</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Book</th>
                            <th>Bio</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($characters as $character)
                            <tr id="char-row-{{ $character->id }}" style="border-top: 1px solid #e5e7eb; transition: background 0.3s;">
                                <td>{{ $character->display_order }}</td>
                                <td>
                                    <div class="item-thumb circle">
                                        @if ($character->image)
                                            <img src="{{ asset('storage/' . $character->image) }}"
                                                alt="{{ $character->name }}"
                                                class="dash-clickable-img"
                                                style="width: 48px; height: 48px; object-fit: cover; border-radius: 50%; cursor: pointer; border: 2px solid var(--border);"
                                                onclick="openModal('{{ asset('storage/' . $character->image) }}', '{{ $character->name }}')"
                                            />
                                        @else
                                            <img src="https://placehold.co/48x48/d4af37/ffffff?text={{ strtoupper(substr($character->name, 0, 1)) }}"
                                                alt="{{ $character->name }}"
                                                style="width: 48px; height: 48px; object-fit: cover; border-radius: 50%; border: 2px solid var(--border);" />
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="item-title" style="font-weight: 600; color: var(--text);">
                                        {{ $character->name }}</div>
                                </td>
                                <td>
                                    <span class="category-tag purple">{{ $character->role }}</span>
                                </td>
                                <td>{{ $character->book->title ?? 'N/A' }}</td>
                                <td>
                                    @if ($character->bio)
                                        <span
                                            style="display: inline-block; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12px; color: var(--text-light);"
                                            title="{{ $character->bio }}">
                                            {{ $character->bio }}
                                        </span>
                                    @else
                                        <span style="font-size: 12px; color: var(--text-light);">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($character->status == 'active')
                                        <span class="badge-status badge-green">Active</span>
                                    @else
                                        <span class="badge-status badge-yellow">Coming Soon</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.characters.edit', $character) }}" class="action-btn edit" title="Edit">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <form action="{{ route('admin.characters.destroy', $character) }}" method="POST"
                                            style="display:inline;" onsubmit="return confirm('Delete this character?')">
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
                                    <i data-feather="users"
                                        style="width: 32px; height: 32px; margin-bottom: 12px; opacity: 0.4;"></i>
                                    <p style="margin: 0; font-size: 14px;">
                                        @if (request('search') || request('status'))
                                            No characters match your filters. <a href="{{ route('admin.characters.index') }}">Clear filters</a>
                                        @else
                                            No characters found. <a href="{{ route('admin.characters.create') }}">Add your first character!</a>
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span>Showing {{ $characters->firstItem() ?? 0 }} to {{ $characters->lastItem() ?? 0 }} of {{ $characters->total() }}
                    character{{ $characters->total() !== 1 ? 's' : '' }}</span>
                <nav>{{ $characters->links() }}</nav>
            </div>
        </div>
    </div>

    {{-- IMAGE MODAL --}}
    <div id="charModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="charModalImg" src="" alt="">
        <p id="charModalTitle" style="color: #fff; text-align: center; margin-top: 12px; font-size: 18px; font-weight: 600;"></p>
    </div>

@endsection

@push('scripts')
<script>
    if (typeof feather !== 'undefined') feather.replace();

    // Search Dropdown - scrolls to row in current table
    const charSearch = document.getElementById('char-search-input');
    const charDropdown = document.getElementById('char-dropdown');
    let charTimeout;

    charSearch.addEventListener('input', function() {
        clearTimeout(charTimeout);
        const query = this.value.trim();
        if (query.length < 2) {
            charDropdown.style.display = 'none';
            return;
        }
        charTimeout = setTimeout(() => {
            fetch('/dashboard-characters/search-ajax?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        charDropdown.innerHTML = '<div class="no-results">No characters found</div>';
                        charDropdown.style.display = 'block';
                        return;
                    }
                    charDropdown.innerHTML = data.map(char => `
                        <div class="search-result-item" style="padding: 14px 18px; cursor: pointer;"
                            onclick="scrollToRow('char-row-${char.id}')">
                            <div class="result-cover" style="width: 44px; height: 44px; border-radius: 50%;">
                                ${char.image ? `<img src="/storage/${char.image}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" onclick="event.stopPropagation(); openModal('/storage/${char.image}', '${char.name.replace(/'/g, "\'")}')">` : `<span style="font-size:14px;">${char.name.charAt(0).toUpperCase()}</span>`}
                            </div>
                            <div class="result-info" style="margin-left: 14px;">
                                <p class="result-title" style="font-size: 14px;">${char.name}</p>
                                <p class="result-author" style="font-size: 13px;">${char.role}</p>
                            </div>
                            <span style="font-size: 13px; color: #7c3aed; font-weight: 600;">#${char.display_order || char.id}</span>
                        </div>
                    `).join('');
                    charDropdown.style.display = 'block';
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!charSearch.contains(e.target) && !charDropdown.contains(e.target)) {
            charDropdown.style.display = 'none';
        }
    });

    function scrollToRow(rowId) {
        charDropdown.style.display = 'none';
        const row = document.getElementById(rowId);
        if (row) {
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            row.style.background = 'rgba(124, 58, 237, 0.15)';
            row.style.borderLeft = '3px solid #7c3aed';
            setTimeout(() => {
                row.style.background = '';
                row.style.borderLeft = '';
            }, 2500);
        } else {
            alert('Character not found on this page. Try changing the page or filters.');
        }
    }

    // Image Modal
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
