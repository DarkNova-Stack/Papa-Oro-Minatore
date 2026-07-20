@extends('dashboard.dashboard-layout')

@section('title', 'Dashboard Overview')

@section('breadcrumb')
    <li class="breadcrumb-item active">Overview</li>
@endsection

@section('page-header')
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="page-header-info">
            <h1>Dashboard Overview</h1>
            <p>Welcome back, {{ auth()->user()->name }}! Here's what's happening today.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('dashboard.export') }}" class="btn-gold" style="text-decoration: none;">
                <i data-feather="download"></i>
                Export Report
            </a>
        </div>
    </div>
@endsection

@section('content')
    <!-- ====== STAT CARDS ROW ====== -->
    <div class="row g-3 mb-4">

        <!-- Total Books -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6">
            <div class="stat-card card-accent-orange animate-in-up">
                <div class="stat-icon orange">
                    <i data-feather="book"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Total Books</div>
                    <div class="stat-value">{{ $totalBooks }}</div>
                    <div class="stat-sub">{{ $availableBooks }} Available, {{ $comingSoonBooks }} Coming Soon</div>
                    <a href="{{ route('admin.books.index') }}" class="stat-link">View all books →</a>
                </div>
            </div>
        </div>

        <!-- Active Digital Products -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6">
            <div class="stat-card card-accent-green animate-in-up">
                <div class="stat-icon green">
                    <i data-feather="package"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Active Digital Products</div>
                    <div class="stat-value">{{ $totalProducts }}</div>
                    <div class="stat-sub">Published & ready for sale</div>
                    <a href="{{ route('admin.digital-products.index') }}" class="stat-link">View all products →</a>
                </div>
            </div>
        </div>

        <!-- Pending Orders — DYNAMIC -->
        <div class="col-xl col-lg-4 col-md-6 col-sm-6">
            <div class="stat-card card-accent-purple animate-in-up">
                <div class="stat-icon purple">
                    <i data-feather="shopping-cart"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value">{{ $totalOrders }}</div>
                    <div class="stat-sub">Total Revenue ${{ number_format($totalRevenue, 2) }}</div>
                    <a href="{{ route('dashboard-orders') }}" class="stat-link">View all orders →</a>
                </div>
            </div>
        </div>

        <!-- Newsletter Subscribers -->

        <div class="col-xl col-lg-4 col-md-6 col-sm-6">
            <div class="stat-card card-accent-blue animate-in-up">
                <div class="stat-icon blue">
                    <i data-feather="users"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Newsletter Subscribers</div>
                    <div class="stat-value">{{ number_format($totalSubscribers) }}</div>
                    <div class="stat-sub"><span class="trend-up">+{{ $weeklySubscribers }}</span> this week</div>
                    <a href="{{ route('admin.newsletter.index') }}" class="stat-link">View all subscribers →</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Stat Cards -->

    <!-- ====== TWO COLUMN LAYOUT ====== -->
    <div class="row g-4">

        <!-- Left Column -->
        <div class="col-lg-8">

            <!-- Recent Orders Table -->
            <div class="content-card">
                <div class="card-header">
                    <h5>Recent Orders</h5>
                    <a href="{{ route('dashboard-orders') }}" class="stat-link" style="margin-top:0">View all orders →</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date/Time</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td><strong>#{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                        <td>{{ $order->created_at->format('M d, Y g:i A') }}</td>
                                        <td>
                                            @if ($order->status == 'paid')
                                                <span class="badge-status badge-green">Paid</span>
                                            @elseif($order->status == 'pending')
                                                <span class="badge-status badge-yellow">Pending</span>
                                            @else
                                                <span
                                                    class="badge-status badge-yellow">{{ ucfirst($order->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="price-display">${{ number_format($order->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center"
                                            style="padding: 24px; color: var(--text-light);">
                                            No orders yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- End Recent Orders -->

        </div>
        <!-- End Left Column -->

    </div>
    <!-- End Two Column Layout -->
@endsection
