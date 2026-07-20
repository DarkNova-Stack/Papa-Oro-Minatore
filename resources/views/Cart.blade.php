<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papa Oro Minatore — Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cart.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                            <span class="nav-premium-cart-badge" id="navCartBadge">{{ $totalItems }}</span>
                        </div>
                        <span class="nav-premium-cart-text">Cart</span>
                    </a>
                    @auth
                        <a href="{{ route('user.profile') }}" class="nav-premium-user" style="margin-left: 12px;">
                            <div class="nav-premium-user-icon-wrap">
                                <svg style="width: 20px; height: 20px; stroke: #ffd33f; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;"
                                    viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <span
                                style="color: #ffd33f; font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500;">Profile</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-gold" style="margin-left: 12px;">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- PAGE BANNER -->
    <section class="premium-page-banner">
        <div class="premium-container">
            <div class="premium-page-banner-inner">
                <div class="premium-page-banner-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                </div>
                <div>
                    <h1 class="premium-page-banner-title">Shopping Cart</h1>
                    <p class="premium-page-banner-subtitle" id="cartBannerSubtitle">
                        {{ $totalItems }} {{ $totalItems === 1 ? 'item' : 'items' }} in your cart
                    </p>
                    <div class="premium-breadcrumb">
                        <a href="{{ url('/') }}">Home</a>
                        <span class="premium-breadcrumb-separator">/</span>
                        <span>Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CART SECTION -->
    <section class="premium-cart-section">
        <div class="premium-container">
            <div class="premium-cart-layout">

                <!-- Cart Items Column -->
                <div class="premium-cart-items" id="cartItemsContainer">
                    @forelse($cartItems as $item)
                        @php
                            $product = $item['product'];
                            $qty = $item['quantity'];
                            $lineTotal = $item['total'];
                        @endphp
                        <div class="premium-cart-item" data-product-id="{{ $product->id }}"
                            id="cart-item-{{ $product->id }}">
                            <div class="premium-cart-item-image">
                                @if ($product->preview_image)
                                    <img src="{{ asset('storage/' . $product->preview_image) }}"
                                        alt="{{ $product->title }}"
                                        style="width:100%;height:100%;object-fit:cover;border-radius:12px;">
                                @else
                                    @php
                                        $color1 = substr(md5($product->title), 0, 6);
                                        $color2 = substr(md5($product->title . 'x'), 0, 6);
                                    @endphp
                                    <div
                                        style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#{{ $color1 }},#{{ $color2 }});border-radius:12px;">
                                        <span
                                            style="font-family:'Cinzel',serif;font-size:2rem;font-weight:700;color:#fff;">
                                            {{ strtoupper(substr($product->title, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="premium-cart-item-details">
                                <span class="premium-cart-item-subtitle">
                                    {{ $product->activity->name ?? 'Digital Product' }}
                                    @if ($product->book)
                                        — Book {{ $product->book->book_number }}
                                    @endif
                                </span>
                                <h3 class="premium-cart-item-title">{{ $product->title }}</h3>
                                <p class="premium-cart-item-format">PDF — Instant Download</p>
                                <div class="premium-cart-item-price" id="item-price-{{ $product->id }}">
                                    ${{ number_format($lineTotal, 2) }}</div>
                            </div>
                            <div class="premium-cart-item-actions">
                                <button class="premium-cart-item-remove"
                                    onclick="removeFromCart({{ $product->id }})">
                                    <svg viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg>
                                    Remove
                                </button>
                                <div class="premium-quantity-control">
                                    <button class="premium-quantity-btn"
                                        onclick="updateQty({{ $product->id }}, -1)">−</button>
                                    <span class="premium-quantity-value"
                                        id="qty-{{ $product->id }}">{{ $qty }}</span>
                                    <button class="premium-quantity-btn"
                                        onclick="updateQty({{ $product->id }}, 1)">+</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="premium-cart-empty">
                            <div class="premium-cart-empty-icon">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="9" cy="21" r="1" />
                                    <circle cx="20" cy="21" r="1" />
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                </svg>
                            </div>
                            <h3 class="premium-cart-empty-title">Your cart is empty</h3>
                            <p class="premium-cart-empty-text">Explore our magical resources and add something
                                wonderful!</p>
                            <a href="{{ route('shop') }}" class="btn-gold"
                                style="padding: 12px 32px; border-radius: 12px; text-decoration: none; display: inline-block;">Continue
                                Shopping</a>
                        </div>
                    @endforelse
                </div>

                <!-- Order Summary Column -->
                <div class="premium-order-summary" id="orderSummary"
                    @if (count($cartItems) === 0) style="display:none;" @endif>
                    <h2 class="premium-order-summary-title">Order Summary</h2>

                    <div class="premium-order-row">
                        <span class="premium-order-label" id="subtotalLabel">Subtotal ({{ $totalItems }}
                            {{ $totalItems === 1 ? 'item' : 'items' }})</span>
                        <span class="premium-order-value"
                            id="subtotalValue">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="premium-order-row">
                        <span class="premium-order-label">Instant Download</span>
                        <span class="premium-order-value">Free</span>
                    </div>

                    <div class="premium-order-divider"></div>

                    <div class="premium-order-total">
                        <span class="premium-order-total-label">Total</span>
                        <span class="premium-order-total-value"
                            id="totalValue">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <a href="{{ url('checkout') }}" class="premium-btn--checkout">Proceed to Checkout</a>
                    <a href="{{ route('shop') }}" class="premium-btn--continue">Continue Shopping</a>

                    <div class="premium-order-secure">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        Secure checkout — SSL encrypted
                    </div>
                </div>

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
        <div class="footer-footer-bottom">© 2025 Papa Oro Minatore. All Rights Reserved.</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function updateQty(productId, change) {
            const qtyEl = document.getElementById('qty-' + productId);
            let newQty = parseInt(qtyEl.textContent) + change;
            if (newQty < 1) newQty = 1;

            fetch('/cart/update/' + productId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        quantity: newQty
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        qtyEl.textContent = newQty;
                        document.getElementById('item-price-' + productId).textContent = '$' + data.itemTotal;
                        document.getElementById('subtotalValue').textContent = '$' + data.subtotal;
                        document.getElementById('totalValue').textContent = '$' + data.total;
                        document.getElementById('subtotalLabel').textContent = 'Subtotal (' + data.totalItems + ' ' + (
                            data.totalItems === 1 ? 'item' : 'items') + ')';
                        document.getElementById('cartBannerSubtitle').textContent = data.totalItems + ' ' + (data
                            .totalItems === 1 ? 'item' : 'items') + ' in your cart';
                        document.getElementById('navCartBadge').textContent = data.totalItems;
                    }
                });
        }

        function removeFromCart(productId) {
            const item = document.getElementById('cart-item-' + productId);
            item.style.transition = 'all 0.35s ease';
            item.style.opacity = '0';
            item.style.transform = 'translateX(-30px)';

            fetch('/cart/remove/' + productId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        setTimeout(() => {
                            item.remove();

                            // Update totals
                            document.getElementById('subtotalValue').textContent = '$' + data.subtotal;
                            document.getElementById('totalValue').textContent = '$' + data.total;
                            document.getElementById('subtotalLabel').textContent = 'Subtotal (' + data
                                .totalItems + ' ' + (data.totalItems === 1 ? 'item' : 'items') + ')';
                            document.getElementById('cartBannerSubtitle').textContent = data.totalItems + ' ' +
                                (data.totalItems === 1 ? 'item' : 'items') + ' in your cart';
                            document.getElementById('navCartBadge').textContent = data.totalItems;

                            // If cart empty, show empty state and hide summary
                            if (data.totalItems === 0) {
                                document.getElementById('orderSummary').style.display = 'none';
                                document.getElementById('cartItemsContainer').innerHTML = `
                                <div class="premium-cart-empty">
                                    <div class="premium-cart-empty-icon">
                                        <svg viewBox="0 0 24 24">
                                            <circle cx="9" cy="21" r="1" />
                                            <circle cx="20" cy="21" r="1" />
                                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                        </svg>
                                    </div>
                                    <h3 class="premium-cart-empty-title">Your cart is empty</h3>
                                    <p class="premium-cart-empty-text">Explore our magical resources and add something wonderful!</p>
                                    <a href="{{ route('shop') }}" class="btn-gold" style="padding: 12px 32px; border-radius: 12px; text-decoration: none; display: inline-block;">Continue Shopping</a>
                                </div>
                            `;
                            }
                        }, 350);
                    }
                });
        }
    </script>

</body>

</html>
