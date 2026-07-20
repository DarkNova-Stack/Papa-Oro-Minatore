@extends('dashboard.dashboard-layout')

@section('title', 'Activities Manager')

@section('breadcrumb')
    <li class="breadcrumb-item active">Activities Manager</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Activities Manager</h1>
            <p>Manage all activity categories shown on the Activities page.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('activities') }}" target="_blank" class="btn-outline">
                <i data-feather="external-link"></i> View on Website
            </a>
            <a href="{{ route('admin.activities.create') }}" class="btn-gold">
                <i data-feather="plus"></i> Add New Category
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
            <h5>All Activity Categories</h5>
            <form method="GET" action="{{ route('admin.activities.index') }}" class="filter-bar">
                <div class="search-input" style="position: relative; flex: 1; max-width: 500px;">
                    <input
                        type="text"
                        id="act-search-input"
                        placeholder="Search categories..."
                        autocomplete="off"
                        style="width: 100%; padding: 12px 16px 12px 44px; font-size: 14px;"
                    />
                    <i data-feather="search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light); width: 18px; height: 18px;"></i>
                    {{-- SEARCH DROPDOWN --}}
                    <div id="act-dropdown" class="search-dropdown-modern" style="display: none;"></div>
                </div>
                <select name="status" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="coming_soon" {{ request('status') == 'coming_soon' ? 'selected' : '' }}>Coming Soon
                    </option>
                </select>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Display Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                            <tr id="act-row-{{ $activity->id }}" style="border-top: 1px solid #e5e7eb; transition: background 0.3s;">
                                <td>{{ $loop->iteration + ($activities->currentPage() - 1) * $activities->perPage() }}</td>
                                <td>
                                    <div class="item-info">
                                        @if ($activity->image)
                                            <div class="item-thumb" style="border-radius:8px; overflow:hidden; cursor:pointer;"
                                                onclick="openModal('{{ asset('storage/' . $activity->image) }}', '{{ $activity->name }}')">
                                                <img src="{{ asset('storage/' . $activity->image) }}"
                                                    style="width:100%; height:100%; object-fit:cover;" alt="{{ $activity->name }}">
                                            </div>
                                        @else
                                            @php
                                                $color1 = substr(md5($activity->name), 0, 6);
                                                $color2 = substr(md5($activity->name . 'x'), 0, 6);
                                            @endphp
                                            <div class="item-thumb"
                                                style="background: linear-gradient(135deg, #{{ $color1 }}, #{{ $color2 }}); border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px;">
                                                {{ $activity->initials }}
                                            </div>
                                        @endif
                                        <div class="item-details">
                                            <span class="item-title">{{ $activity->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ Str::limit($activity->short_description, 60) }}</td>
                                <td>
                                    @if ($activity->status === 'active')
                                        <span class="badge-status badge-green">Active</span>
                                    @else
                                        <span class="badge-status badge-yellow">Coming Soon</span>
                                    @endif
                                </td>
                                <td>{{ $activity->display_order }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.activities.edit', $activity) }}" class="action-btn edit"
                                            title="Edit">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <a href="{{ route('activities') }}#activity-{{ $activity->slug }}" target="_blank"
                                            class="action-btn view" title="View">
                                            <i data-feather="eye"></i>
                                        </a>
                                        <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST"
                                            style="display:inline;" onsubmit="return confirm('Delete this activity?');">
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
                                <td colspan="6" class="text-center" style="padding: 40px; color: var(--text-light);">
                                    <i data-feather="activity" style="width: 32px; height: 32px; margin-bottom: 12px; opacity: 0.4;"></i>
                                    <p style="margin: 0; font-size: 14px;">
                                        @if (request('search') || request('status'))
                                            No activities match your filters. <a href="{{ route('admin.activities.index') }}">Clear filters</a>
                                        @else
                                            No activities found. <a href="{{ route('admin.activities.create') }}">Add your first category!</a>
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-footer">
            <span>Showing {{ $activities->firstItem() ?? 0 }} to {{ $activities->lastItem() ?? 0 }} of
                {{ $activities->total() }} categories</span>
            <nav>{{ $activities->links() }}</nav>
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

    // Search Dropdown - scrolls to row in current table
    const actSearch = document.getElementById('act-search-input');
    const actDropdown = document.getElementById('act-dropdown');
    let actTimeout;

    actSearch.addEventListener('input', function() {
        clearTimeout(actTimeout);
        const query = this.value.trim();
        if (query.length < 2) {
            actDropdown.style.display = 'none';
            return;
        }
        actTimeout = setTimeout(() => {
            fetch('/dashboard-activities/search-ajax?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        actDropdown.innerHTML = '<div class="no-results">No activities found</div>';
                        actDropdown.style.display = 'block';
                        return;
                    }
                    actDropdown.innerHTML = data.map(act => `
                        <div class="search-result-item" style="padding: 14px 18px; cursor: pointer;"
                            onclick="scrollToRow('act-row-${act.id}')">
                            <div class="result-cover" style="width: 44px; height: 44px; border-radius: 8px;">
                                ${act.image ? `<img src="/storage/${act.image}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;" onclick="event.stopPropagation(); openModal('/storage/${act.image}', '${act.name.replace(/'/g, "\'")}')">` : `<span style="font-size:14px;">${act.name.charAt(0).toUpperCase()}</span>`}
                            </div>
                            <div class="result-info" style="margin-left: 14px;">
                                <p class="result-title" style="font-size: 14px;">${act.name}</p>
                                <p class="result-author" style="font-size: 13px;">${act.status === 'active' ? 'Active' : 'Coming Soon'}</p>
                            </div>
                            <span style="font-size: 13px; color: #2563eb; font-weight: 600;">#${act.display_order || act.id}</span>
                        </div>
                    `).join('');
                    actDropdown.style.display = 'block';
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!actSearch.contains(e.target) && !actDropdown.contains(e.target)) {
            actDropdown.style.display = 'none';
        }
    });

    function scrollToRow(rowId) {
        actDropdown.style.display = 'none';
        const row = document.getElementById(rowId);
        if (row) {
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            row.style.background = 'rgba(37, 99, 235, 0.15)';
            row.style.borderLeft = '3px solid #2563eb';
            setTimeout(() => {
                row.style.background = '';
                row.style.borderLeft = '';
            }, 2500);
        } else {
            alert('Activity not found on this page. Try changing the page or filters.');
        }
    }

    // Image Modal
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
