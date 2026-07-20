<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed — Papa Oro Minatore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/confirmation.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        .promo-discount-row { color: #27ae60; font-weight: 500; }
        .promo-code-badge {
            display: inline-block;
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid #d4af37;
            color: #d4af37;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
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
                            <span class="nav-premium-cart-badge" id="navCartBadge">{{ $totalItems ?? 0 }}</span>
                        </div>
                        <span class="nav-premium-cart-text">Cart</span>
                    </a>
                    @auth
                        <a href="{{ route('user.profile') }}" class="nav-premium-user" style="margin-left: 12px;">
                            <div class="nav-premium-user-icon-wrap">
                                <svg style="width: 20px; height: 20px; stroke: #ffd33f; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;" viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <span style="color: #ffd33f; font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500;">Profile</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-gold" style="margin-left: 12px;">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- CONFIRMATION BANNER -->
    <section class="premium-confirmation-banner">
        <div class="premium-container">
            <div class="premium-confirmation-banner-inner">
                <h1 class="premium-confirmation-banner-title">Order Confirmed</h1>
                <p class="premium-confirmation-banner-subtitle">Your {{ strtolower($category ?? 'items') }} are ready to download</p>
                <div class="premium-checkout-steps">
                    <div class="premium-checkout-step premium-checkout-step--completed">
                        <span class="premium-checkout-step-number">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        <span class="premium-checkout-step-label">Cart</span>
                    </div>
                    <div class="premium-checkout-step-connector premium-checkout-step-connector--active"></div>
                    <div class="premium-checkout-step premium-checkout-step--completed">
                        <span class="premium-checkout-step-number">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        <span class="premium-checkout-step-label">Details</span>
                    </div>
                    <div class="premium-checkout-step-connector premium-checkout-step-connector--active"></div>
                    <div class="premium-checkout-step premium-checkout-step--completed">
                        <span class="premium-checkout-step-number">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        <span class="premium-checkout-step-label">Confirmation</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONFIRMATION SECTION -->
    <section class="premium-confirmation-section">
        <div class="premium-container">
            <div class="premium-confirmation-layout">

                <!-- Main Content -->
                <div class="premium-confirmation-main">

                    <!-- Success Card -->
                    <div class="premium-success-card">
                        <div class="premium-success-icon">
                            <svg viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </div>
                        <h2 class="premium-success-title">Thank You for Your Order!</h2>
                        <p class="premium-success-subtitle">Your payment has been processed successfully.</p>
                        <div class="premium-success-order-id">
                            Order ID: <span>#{{ $checkout->order_number }}</span>
                        </div>
                        @if($checkout->promoCode)
                            <div class="promo-code-badge mt-3">
                                Promo Applied: {{ $checkout->promoCode->code }} ({{ $checkout->promoCode->discount }}% off)
                            </div>
                        @endif
                    </div>

                    <!-- Order Details -->
                    <div class="premium-details-card">
                        <h2 class="premium-details-card-title">
                            <svg viewBox="0 0 24 24">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                <line x1="3" y1="6" x2="21" y2="6" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            Order Details
                        </h2>

                        @php $itemCount = 0; @endphp
                        @foreach ($checkout->items as $item)
                            @php $itemCount += $item->quantity; @endphp
                            <div class="premium-order-item">
                                <div class="premium-order-item-image">
                                    <div class="premium-image-placeholder">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                                        </svg>
                                    </div>
                                    <span class="premium-order-item-qty">{{ $item->quantity }}</span>
                                </div>
                                <div class="premium-order-item-info">
                                    <div class="premium-order-item-name">{{ $item->product_name }}</div>
                                    <div class="premium-order-item-book">{{ $item->digitalProduct->category ?? 'Digital Product' }}</div>
                                    <div class="premium-order-item-format">PDF — {{ $item->digitalProduct->file_size ?? 'Digital Download' }}</div>
                                </div>
                                <div class="premium-order-item-price">${{ number_format($item->total_price, 2) }}</div>
                            </div>
                        @endforeach

                        <div class="premium-order-totals">
                            <div class="premium-order-totals-row">
                                <span class="premium-order-totals-label">Subtotal ({{ $itemCount }} items)</span>
                                <span class="premium-order-totals-value">${{ number_format($checkout->subtotal, 2) }}</span>
                            </div>

                            @if($checkout->discount_amount > 0)
                                <div class="premium-order-totals-row promo-discount-row">
                                    <span class="premium-order-totals-label">
                                        Discount @if($checkout->promoCode)({{ $checkout->promoCode->discount }}%)@endif
                                    </span>
                                    <span class="premium-order-totals-value">-${{ number_format($checkout->discount_amount, 2) }}</span>
                                </div>
                            @endif

                            <div class="premium-order-totals-row">
                                <span class="premium-order-totals-label">Shipping</span>
                                <span class="premium-order-totals-value" style="color: #27ae60; font-weight: 600;">Free</span>
                            </div>
                            <div class="premium-order-totals-divider"></div>
                            <div class="premium-order-totals-row premium-order-totals-row--total">
                                <span class="premium-order-totals-label">Total Paid</span>
                                <span class="premium-order-totals-value">${{ number_format($checkout->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <div class="premium-details-card">
                        <h2 class="premium-details-card-title">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            Customer Information
                        </h2>

                        <div class="premium-customer-info-grid">
                            <div class="premium-customer-info-block">
                                <div class="premium-customer-info-block-title">Contact</div>
                                <div class="premium-customer-info-item">{{ $checkout->email ?? auth()->user()->email ?? 'N/A' }}</div>
                                <div class="premium-customer-info-item premium-customer-info-item--muted">{{ $checkout->phone ?? 'No phone provided' }}</div>
                            </div>
                            <div class="premium-customer-info-block">
                                <div class="premium-customer-info-block-title">Billing Address</div>
                                <div class="premium-customer-info-item">{{ $checkout->first_name ?? 'Guest' }} {{ $checkout->last_name }}</div>
                                <div class="premium-customer-info-item premium-customer-info-item--muted">
                                    {{ $checkout->address }}{{ $checkout->address2 ? ', ' . $checkout->address2 : '' }}
                                </div>
                                <div class="premium-customer-info-item premium-customer-info-item--muted">
                                    {{ $checkout->city }}, {{ $checkout->state }} {{ $checkout->zip }}</div>
                                <div class="premium-customer-info-item premium-customer-info-item--muted">{{ $checkout->country }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Download Section -->
                    <div class="premium-download-card">
                        <div class="premium-download-card-inner">
                            <h2 class="premium-download-title">Download Your {{ $category ?? 'Files' }}</h2>
                            <p class="premium-download-subtitle">Click the buttons below to download your files. You can also access them anytime from your order confirmation email.</p>

                            <div class="premium-download-items">
                                @foreach ($checkout->items as $item)
                                    @if ($item->digitalProduct && $item->digitalProduct->digital_file)
                                        <div class="premium-download-item">
                                            <div class="premium-download-item-icon">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                    <polyline points="14 2 14 8 20 8" />
                                                </svg>
                                            </div>
                                            <div class="premium-download-item-info">
                                                <div class="premium-download-item-name">{{ $item->product_name }}</div>
                                                <div class="premium-download-item-size">PDF Download</div>
                                            </div>
                                            <a href="{{ route('download', $item) }}" class="premium-download-item-btn" style="text-decoration: none;">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                    <polyline points="7 10 12 15 17 10" />
                                                    <line x1="12" y1="15" x2="12" y2="3" />
                                                </svg>
                                                Download
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="premium-confirmation-actions">
                        <a href="{{ url('books') }}" class="premium-btn premium-btn--outline">Continue Shopping</a>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="premium-confirmation-sidebar">
                    <div class="premium-sidebar-card">
                        <h3 class="premium-sidebar-card-title">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            Order Timeline
                        </h3>
                        <div class="premium-timeline">
                            <div class="premium-timeline-item">
                                <div class="premium-timeline-item-status">Order Placed</div>
                                <div class="premium-timeline-item-time">{{ $checkout->created_at->format('F j, Y — g:i A') }}</div>
                            </div>
                            <div class="premium-timeline-item">
                                <div class="premium-timeline-item-status">Payment Confirmed</div>
                                <div class="premium-timeline-item-time">{{ $checkout->created_at->format('F j, Y — g:i A') }}</div>
                            </div>
                            <div class="premium-timeline-item">
                                <div class="premium-timeline-item-status">Downloads Ready</div>
                                <div class="premium-timeline-item-time">Available now — {{ $checkout->items->count() }} files</div>
                            </div>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-footer">
        <div class="footer-footer-container">
            <div class="footer-footer-brand">
                <div class="footer-footer-logo"></div>
                <div class="footer-footer-brand-text">
                    <h3>PAPA ORO<br>MINATORE</h3>
                    <p>Adventure. Discovery. Wonder.</p>
                </div>
            </div>
            <div class="footer-footer-links">
                <h4>QUICK LINKS</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('books') }}">Books</a></li>
                    <li><a href="{{ url('characters') }}">Characters</a></li>
                    <li><a href="{{ url('about') }}">About Papa Oro</a></li>
                    <li><a href="{{ url('activities') }}">Activities</a></li>
                    <li><a href="{{ url('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="footer-footer-newsletter">
                <h4>JOIN OUR ADVENTURE CLUB</h4>
                <p>Get updates on new books, activities, printables and special surprises.</p>
                <form class="footer-footer-form" method="POST" action="{{ route('newsletter.subscribe') }}">
                    @csrf
                    <input type="hidden" name="source" value="footer">
                    <input type="email" name="email" placeholder="Enter your email address" required>
                    <button type="submit">SUBSCRIBE</button>
                </form>
            </div>
        </div>
        <div class="footer-footer-bottom">
            © 2025 Papa Oro Minatore. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
