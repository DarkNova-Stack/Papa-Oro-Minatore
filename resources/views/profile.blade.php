<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — Papa Oro Minatore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        :root {
            --gold: #ffd33f;
            --gold-light: #ffe98a;
            --gold-dark: #c79c15;
            --bg: #0f0c08;
            --bg-secondary: #1a140d;
            --bg-card: #21180f;
            --cream: #f4f0e7;
            --muted: #d8d1c4;
            --border: rgba(255, 211, 63, .15);
        }

        body {
            background: var(--bg);
            color: var(--cream);
            font-family: 'Poppins', sans-serif;
            padding-top: 80px;
        }

        .profile-hero {
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-card) 100%);
            border-bottom: 1px solid var(--border);
            padding: 60px 0 40px;
        }

        .profile-hero-inner {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--bg);
            border: 3px solid rgba(255, 211, 63, 0.3);
            box-shadow: 0 0 30px rgba(255, 211, 63, 0.2);
        }

        .profile-hero-info h1 {
            font-family: 'Cinzel', serif;
            font-size: 28px;
            color: var(--gold);
            margin: 0;
        }

        .profile-hero-info p {
            color: var(--muted);
            font-size: 14px;
            margin: 4px 0 0;
        }

        .profile-stats {
            display: flex;
            gap: 16px;
            margin-top: 20px;
        }

        .profile-stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 24px;
            text-align: center;
            min-width: 120px;
        }

        .profile-stat-value {
            font-family: 'Cinzel', serif;
            font-size: 22px;
            color: var(--gold);
            font-weight: 700;
        }

        .profile-stat-label {
            font-size: 12px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }

        .profile-section {
            margin-top: 40px;
        }

        .profile-section-title {
            font-family: 'Cinzel', serif;
            font-size: 20px;
            color: var(--gold);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-section-title svg {
            width: 20px;
            height: 20px;
            stroke: var(--gold);
        }

        .order-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            border-color: rgba(255, 211, 63, 0.3);
            box-shadow: 0 0 20px rgba(255, 211, 63, 0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .order-number {
            font-family: 'Cinzel', serif;
            color: var(--gold);
            font-size: 16px;
            font-weight: 700;
        }

        .order-date {
            font-size: 12px;
            color: var(--muted);
        }

        .order-status {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-paid {
            background: rgba(39, 174, 96, 0.15);
            color: #27ae60;
        }

        .status-pending {
            background: rgba(241, 196, 15, 0.15);
            color: #f1c40f;
        }

        .order-items {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .order-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .order-item-name {
            color: var(--cream);
        }

        .order-item-price {
            color: var(--gold);
            font-weight: 600;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            font-weight: 600;
        }

        .order-total-label {
            color: var(--muted);
        }

        .order-total-value {
            color: var(--gold);
            font-family: 'Cinzel', serif;
            font-size: 18px;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid rgba(231, 76, 60, 0.4);
            color: #e74c3c;
            padding: 10px 24px;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: rgba(231, 76, 60, 0.1);
            border-color: #e74c3c;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--muted);
        }

        .empty-state svg {
            width: 48px;
            height: 48px;
            stroke: var(--gold);
            opacity: 0.3;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <!-- NAVBAR (same as other pages) -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-custom-navbar">
        <div class="container">
            <a class="navbar-brand nav-premium-brand" href="{{ url('/') }}">
                <span class="nav-brand-title">Papa Oro Minatore</span>
                <span class="nav-brand-subtitle">The Little Gold Particles</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('books') }}">Books</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('activities') }}">Activities</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('characters') }}">Characters</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('about') }}">Author</a></li>
                </ul>
                <div class="nav-navbar-actions">
                    <a href="{{ url('contact') }}" class="btn btn-gold">Contact</a>
                    <a href="{{ url('cart') }}" class="nav-premium-cart">
                        <div class="nav-premium-cart-icon-wrap">
                            <svg class="nav-premium-cart-icon" viewBox="0 0 24 24">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <span class="nav-premium-cart-badge" id="navCartBadge">{{ $totalItems }}</span>
                        </div>
                        <span class="nav-premium-cart-text">Cart</span>
                    </a>
                    <a href="{{ route('user.profile') }}" class="nav-premium-user" style="margin-left: 12px;">
                        <div class="nav-premium-user-icon-wrap">
                            <svg style="width: 20px; height: 20px; stroke: #ffd33f; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;" viewBox="0 0 24 24">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <span style="color: #ffd33f; font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500;">Profile</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- PROFILE HERO -->
    <section class="profile-hero">
        <div class="container">
            <div class="profile-hero-inner">
                <div class="profile-hero-info">
                    <h1>{{ $user->name }}</h1>
                    <p>{{ $user->email }} · Member since {{ $user->created_at->format('F Y') }}</p>
                </div>
            </div>

            <div class="profile-stats">
                <div class="profile-stat-card">
                    <div class="profile-stat-value">{{ $totalOrders }}</div>
                    <div class="profile-stat-label">Orders</div>
                </div>
                <div class="profile-stat-card">
                    <div class="profile-stat-value">${{ number_format($totalSpent, 2) }}</div>
                    <div class="profile-stat-label">Total Spent</div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROFILE CONTENT -->
    <section class="profile-section">
        <div class="container">
            <h2 class="profile-section-title">
                <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                My Orders
            </h2>

            @forelse($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-number">#{{ $order->order_number }}</span>
                            <span class="order-date">{{ $order->created_at->format('F j, Y · g:i A') }}</span>
                        </div>
                        <span class="order-status {{ $order->status == 'paid' ? 'status-paid' : 'status-pending' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="order-items">
                        @foreach($order->items as $item)
                            <div class="order-item-row">
                                <span class="order-item-name">
                                    {{ $item->product_name }} × {{ $item->quantity }}
                                </span>
                                <span class="order-item-price">${{ number_format($item->total_price, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="order-total">
                        <span class="order-total-label">Total</span>
                        <span class="order-total-value">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    <p>No orders yet. <a href="{{ route('shop') }}" style="color: #ffd33f;">Start shopping →</a></p>
                </div>
            @endforelse

            <div style="margin-top: 40px; text-align: center;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
