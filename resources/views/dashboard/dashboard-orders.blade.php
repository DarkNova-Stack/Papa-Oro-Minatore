@extends('dashboard.dashboard-layout')

@section('title', 'Orders / Downloads')

@section('breadcrumb')
<li class="breadcrumb-item active">Orders / Downloads</li>
@endsection

@section('page-header')
<div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div class="page-header-info">
        <h1>Orders / Downloads</h1>
        <p>View and manage customer orders and download activity.</p>
    </div>
    <div class="page-header-actions">
        <div class="date-range">
            <i data-feather="calendar"></i> {{ now()->startOfWeek()->format('M d') }} - {{ now()->endOfWeek()->format('M d, Y') }}
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Stat Cards Row -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
        <div class="stat-card card-accent-orange animate-in-up">
            <div class="stat-icon orange">
                <i data-feather="shopping-cart"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ $totalOrders }}</div>
                <div class="stat-sub">
                    <span class="trend-up">+{{ $weekOrders }}</span> this week
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
        <div class="stat-card card-accent-green animate-in-up">
            <div class="stat-icon green">
                <i data-feather="dollar-sign"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">${{ number_format($totalRevenue, 2) }}</div>
                <div class="stat-sub">
                    <span class="trend-up">+${{ number_format($weekRevenue, 2) }}</span> this week
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
        <div class="stat-card card-accent-purple animate-in-up">
            <div class="stat-icon purple">
                <i data-feather="download"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Downloads</div>
                <div class="stat-value">{{ $downloads }}</div>
                <div class="stat-sub">
                    <span class="trend-up">+{{ $weekDownloads }}</span> this week
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
        <div class="stat-card card-accent-blue animate-in-up">
            <div class="stat-icon blue">
                <i data-feather="clock"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Pending</div>
                <div class="stat-value">{{ $pending }}</div>
                <div class="stat-sub">Awaiting payment</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="content-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('dashboard-orders') }}" class="filter-bar">
            <div class="search-input">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by order #, customer name or email..." />
            </div>
            <select name="status" onchange="this.form.submit()">
                <option value="all">All Status</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            <select name="product" onchange="this.form.submit()">
                <option value="all">All Products</option>
                @foreach($productList as $prod)
                    <option value="{{ $prod->id }}" {{ request('product') == $prod->id ? 'selected' : '' }}>
                        {{ $prod->title }}
                    </option>
                @endforeach
            </select>
            @if(request('search') || request('status') || request('product'))
                <a href="{{ route('dashboard-orders') }}" class="btn-outline btn-sm" style="text-decoration:none;">Clear Filters</a>
            @endif
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="content-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Download Status</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        @php
                            $initials = strtoupper(substr($order->first_name, 0, 1) . substr($order->last_name, 0, 1));
                            $itemCount = $order->items->count();
                            $productNames = $order->items->pluck('product_name')->toArray();
                            $firstProduct = $productNames[0] ?? '—';
                            $remaining = $itemCount - 1;
                        @endphp
                        <tr>
                            <td><strong>#{{ $order->order_number }}</strong></td>
                            <td>
                                <div class="item-info">
                                    <div class="item-thumb circle" style="background: var(--blue-bg); color: var(--orange); font-weight: 700; font-size: 13px;">
                                        {{ $initials }}
                                    </div>
                                    <div class="item-details">
                                        <div class="item-title">{{ $order->first_name }} {{ $order->last_name }}</div>
                                        <div class="item-subtitle">{{ $order->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($itemCount == 1)
                                    <span style="font-weight: 600; color: var(--text-dark)">1 item:</span><br>
                                    <span>{{ $firstProduct }}</span>
                                @elseif($itemCount == 2)
                                    <span style="font-weight: 600; color: var(--text-dark)">2 items:</span><br>
                                    <span>{{ $productNames[0] }}</span>,<br>
                                    <span>{{ $productNames[1] }}</span>
                                @else
                                    <span style="font-weight: 600; color: var(--text-dark)">{{ $itemCount }} items:</span><br>
                                    <span>{{ $firstProduct }}</span> + {{ $remaining }} more
                                @endif
                            </td>
                            <td><span class="price-display">${{ number_format($order->total, 2) }}</span></td>
                            <td>
                                @if($order->status == 'paid')
                                    <span class="badge-status badge-green">Paid</span>
                                    <span class="badge-status badge-blue" style="margin-left: 4px; font-size: 10px">Stripe</span>
                                @elseif($order->status == 'pending')
                                    <span class="badge-status badge-yellow">Pending</span>
                                    <span class="badge-status badge-yellow" style="margin-left: 4px; font-size: 10px">Pending</span>
                                @else
                                    <span class="badge-status badge-yellow">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($order->status == 'paid')
                                    <span class="badge-status badge-blue">Sent</span>
                                @else
                                    <span class="badge-status badge-yellow">Pending</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('M d') }}</td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn-outline btn-sm" title="View Details" onclick="alert('Order: {{ $order->order_number }}\nTotal: ${{ number_format($order->total, 2) }}\nCustomer: {{ $order->email }}')">
                                        <i data-feather="eye" style="width: 14px; height: 14px"></i>
                                        View Details
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 40px; color: var(--text-light);">
                                <i data-feather="shopping-bag" style="width: 32px; height: 32px; margin-bottom: 12px; opacity: 0.4;"></i>
                                <p style="margin: 0; font-size: 14px;">
                                    @if(request('search') || request('status') || request('product'))
                                        No orders match your filters. <a href="{{ route('dashboard-orders') }}">Clear filters</a>
                                    @else
                                        No orders yet.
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
        <span>Showing {{ $orders->count() }} order{{ $orders->count() != 1 ? 's' : '' }}</span>
    </div>
</div>
@endsection
