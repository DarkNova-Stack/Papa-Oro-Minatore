@extends('dashboard.dashboard-layout')

@section('title', 'Newsletter Subscribers')

@section('breadcrumb')
    <li class="breadcrumb-item active">Newsletter</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Newsletter Subscribers</h1>
            <p>Manage your newsletter subscribers and export your list.</p>
        </div>
        <div class="page-header-actions">
            <button class="btn-gold" onclick="document.getElementById('addSubscriberForm').style.display='block'">
                <i data-feather="plus"></i> Add Subscriber
            </button>
        </div>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="stat-card card-accent-yellow animate-in-up">
                <div class="stat-icon yellow">
                    <i data-feather="users"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Total Subscribers</div>
                    <div class="stat-value">{{ number_format($totalCount) }}</div>
                    <div class="stat-sub">
                        <span class="trend-up">+{{ $monthlyCount }}</span> this month
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="content-card mb-4">
        <div class="card-body" style="padding: 16px 20px">
            <form method="GET" action="{{ route('admin.newsletter.index') }}" class="filter-bar">
                <div class="search-input">
                    <input type="text" name="search" placeholder="Search by email..." value="{{ request('search') }}" />
                </div>
                <select name="source" onchange="this.form.submit()">
                    <option value="all" {{ request('source') == 'all' ? 'selected' : '' }}>All Sources</option>
                    <option value="website" {{ request('source') == 'website' ? 'selected' : '' }}>Website Signup</option>
                    <option value="activities" {{ request('source') == 'activities' ? 'selected' : '' }}>Activities Page
                    </option>
                    <option value="footer" {{ request('source') == 'footer' ? 'selected' : '' }}>Footer Form</option>
                    <option value="contact" {{ request('source') == 'contact' ? 'selected' : '' }}>Contact Page</option>
                    <option value="popup" {{ request('source') == 'popup' ? 'selected' : '' }}>Popup Form</option>
                    <option value="manual" {{ request('source') == 'manual' ? 'selected' : '' }}>Manual</option>
                </select>
                <select name="status" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="subscribed" {{ request('status') == 'subscribed' ? 'selected' : '' }}>Subscribed
                    </option>
                    <option value="unsubscribed" {{ request('status') == 'unsubscribed' ? 'selected' : '' }}>Unsubscribed
                    </option>
                </select>
            </form>
        </div>
    </div>

    <!-- Add Subscriber Form (hidden by default) -->
    <div class="content-card mb-4" id="addSubscriberForm" style="display: none;">
        <div class="card-header">
            <h5>Add New Subscriber</h5>
            <button class="btn-outline btn-sm"
                onclick="document.getElementById('addSubscriberForm').style.display='none'">Cancel</button>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.newsletter.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required
                            placeholder="subscriber@email.com">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Source <span class="text-danger">*</span></label>
                        <select name="source" class="form-select" required>
                            <option value="manual">Manual</option>
                            <option value="website">Website Signup</option>
                            <option value="footer">Footer Form</option>
                            <option value="contact">Contact Page</option>
                            <option value="activities">Activities Page</option>
                            <option value="popup">Popup Form</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="subscribed">Subscribed</option>
                            <option value="unsubscribed">Unsubscribed</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn-gold btn-sm">Add Subscriber</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="content-card">
        <div class="card-header">
            <h5>Subscribers</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Name</th>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Date Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscribers as $subscriber)
                            <tr>
                                <td><strong>{{ $subscriber->email }}</strong></td>
                                <td>{{ $subscriber->name ?? '—' }}</td>
                                <td>
                                    @php
                                        $sourceColors = [
                                            'website' => 'blue',
                                            'footer' => 'teal',
                                            'contact' => 'purple',
                                            'activities' => 'orange',
                                            'popup' => 'purple',
                                            'manual' => 'yellow',
                                        ];
                                        $color = $sourceColors[$subscriber->source] ?? 'blue';
                                    @endphp
                                    <span
                                        class="category-tag {{ $color }}">{{ ucfirst(str_replace('-', ' ', $subscriber->source)) }}</span>
                                </td>
                                <td>
                                    @if ($subscriber->status === 'subscribed')
                                        <span class="badge-status badge-green">Subscribed</span>
                                    @else
                                        <span class="badge-status badge-red">Unsubscribed</span>
                                    @endif
                                </td>
                                <td>{{ $subscriber->subscribed_at?->format('M d, Y') ?? $subscriber->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <form action="{{ route('admin.newsletter.toggle', $subscriber) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="action-btn edit" title="Toggle Status">
                                                <i data-feather="refresh-cw"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.newsletter.destroy', $subscriber) }}"
                                            method="POST" style="display:inline;"
                                            onsubmit="return confirm('Delete this subscriber?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn" title="Delete"
                                                style="background:none;border:none;padding:0;cursor:pointer;color:inherit;">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No subscribers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-footer">
            <span>Showing {{ $subscribers->firstItem() ?? 0 }} to {{ $subscribers->lastItem() ?? 0 }} of
                {{ $subscribers->total() }} subscribers</span>
            <nav>{{ $subscribers->links() }}</nav>
        </div>
    </div>
@endsection
