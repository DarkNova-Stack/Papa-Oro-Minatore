<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Papa Oro Minatore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        .StripeElement {
            background: #1a1a1a;
            border: 1px solid #d4af37;
            border-radius: 8px;
            padding: 12px 16px;
            color: #fff;
        }
        .StripeElement--focus {
            border-color: #f0c14b;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }
        .StripeElement--invalid {
            border-color: #e74c3c;
        }
        #card-errors {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 6px;
            display: none;
        }
        .promo-code-section {
            margin-bottom: 1.5rem;
        }
        .promo-code-section .form-label {
            font-family: 'Cinzel', serif;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #d4af37;
            margin-bottom: 0.5rem;
        }
        .promo-code-section .form-control {
            background: #1a1a1a;
            border: 1px solid #d4af37;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            padding: 0.6rem 0.875rem;
            border-radius: 6px 0 0 6px;
        }
        .promo-code-section .form-control:focus {
            background: #1a1a1a;
            border-color: #f0c14b;
            color: #fff;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }
        .promo-code-section .form-control::placeholder {
            color: #888;
        }
        .promo-code-section .btn-outline-gold {
            background: transparent;
            border: 1px solid #d4af37;
            color: #d4af37;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.6rem 1rem;
            border-radius: 0 6px 6px 0;
            transition: all 0.3s ease;
        }
        .promo-code-section .btn-outline-gold:hover {
            background: #d4af37;
            color: #0a0a0a;
        }
        .promo-applied-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(39, 174, 96, 0.15);
            border: 1px solid #27ae60;
            color: #27ae60;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .promo-applied-badge button {
            background: none;
            border: none;
            color: #27ae60;
            font-size: 1.1rem;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            margin: 0;
            transition: color 0.2s;
        }
        .promo-applied-badge button:hover {
            color: #e74c3c;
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

    <!-- CHECKOUT BANNER -->
    <section class="premium-checkout-banner">
        <div class="premium-container">
            <div class="premium-checkout-banner-inner">
                <h1 class="premium-checkout-banner-title">Checkout</h1>
                <p class="premium-checkout-banner-subtitle">Complete your purchase to get instant access</p>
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
                    <div class="premium-checkout-step premium-checkout-step--active">
                        <span class="premium-checkout-step-number">2</span>
                        <span class="premium-checkout-step-label">Details</span>
                    </div>
                    <div class="premium-checkout-step-connector"></div>
                    <div class="premium-checkout-step">
                        <span class="premium-checkout-step-number">3</span>
                        <span class="premium-checkout-step-label">Confirmation</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CHECKOUT SECTION -->
    <section class="premium-checkout-section">
        <div class="premium-container">
            <div class="premium-checkout-layout">

                <!-- Checkout Form -->
                <form class="premium-checkout-form" id="premiumCheckoutForm" novalidate>
                    @csrf

                    <!-- HIDDEN INPUTS MUST BE FIRST INSIDE FORM -->
                    <input type="hidden" name="promo_code" id="promo-code-field" value="">
                    <input type="hidden" name="subtotal" id="subtotal-field" value="{{ $subtotal }}">
                    <input type="hidden" name="total" id="total-field" value="{{ $total }}">
                    <input type="hidden" name="stripe_payment_intent_id" id="payment-intent-id" value="{{ $paymentIntent->id }}">

                    <!-- Billing Address -->
                    <div class="premium-form-card">
                        <h2 class="premium-form-card-title">
                            <svg viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            Billing Address
                        </h2>
                        <div class="premium-form-row premium-form-row--single">
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="address">Street Address <span class="premium-required">*</span></label>
                                <input type="text" id="address" name="address" class="premium-form-input" placeholder="123 Main Street" required>
                                <div class="premium-form-error">Address is required</div>
                            </div>
                        </div>
                        <div class="premium-form-row premium-form-row--single">
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="address2">Apartment, Suite, etc. (optional)</label>
                                <input type="text" id="address2" name="address2" class="premium-form-input" placeholder="Apt 4B">
                            </div>
                        </div>
                        <div class="premium-form-row">
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="city">City <span class="premium-required">*</span></label>
                                <input type="text" id="city" name="city" class="premium-form-input" placeholder="New York" required>
                                <div class="premium-form-error">City is required</div>
                            </div>
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="state">State / Province <span class="premium-required">*</span></label>
                                <select id="state" name="state" class="premium-form-select" required>
                                    <option value="">Select State</option>
                                    <option value="AL">Alabama</option>
                                    <option value="AK">Alaska</option>
                                    <option value="AZ">Arizona</option>
                                    <option value="AR">Arkansas</option>
                                    <option value="CA">California</option>
                                    <option value="CO">Colorado</option>
                                    <option value="CT">Connecticut</option>
                                    <option value="DE">Delaware</option>
                                    <option value="FL">Florida</option>
                                    <option value="GA">Georgia</option>
                                    <option value="HI">Hawaii</option>
                                    <option value="ID">Idaho</option>
                                    <option value="IL">Illinois</option>
                                    <option value="IN">Indiana</option>
                                    <option value="IA">Iowa</option>
                                    <option value="KS">Kansas</option>
                                    <option value="KY">Kentucky</option>
                                    <option value="LA">Louisiana</option>
                                    <option value="ME">Maine</option>
                                    <option value="MD">Maryland</option>
                                    <option value="MA">Massachusetts</option>
                                    <option value="MI">Michigan</option>
                                    <option value="MN">Minnesota</option>
                                    <option value="MS">Mississippi</option>
                                    <option value="MO">Missouri</option>
                                    <option value="MT">Montana</option>
                                    <option value="NE">Nebraska</option>
                                    <option value="NV">Nevada</option>
                                    <option value="NH">New Hampshire</option>
                                    <option value="NJ">New Jersey</option>
                                    <option value="NM">New Mexico</option>
                                    <option value="NY">New York</option>
                                    <option value="NC">North Carolina</option>
                                    <option value="ND">North Dakota</option>
                                    <option value="OH">Ohio</option>
                                    <option value="OK">Oklahoma</option>
                                    <option value="OR">Oregon</option>
                                    <option value="PA">Pennsylvania</option>
                                    <option value="RI">Rhode Island</option>
                                    <option value="SC">South Carolina</option>
                                    <option value="SD">South Dakota</option>
                                    <option value="TN">Tennessee</option>
                                    <option value="TX">Texas</option>
                                    <option value="UT">Utah</option>
                                    <option value="VT">Vermont</option>
                                    <option value="VA">Virginia</option>
                                    <option value="WA">Washington</option>
                                    <option value="WV">West Virginia</option>
                                    <option value="WI">Wisconsin</option>
                                    <option value="WY">Wyoming</option>
                                </select>
                                <div class="premium-form-error">State is required</div>
                            </div>
                        </div>
                        <div class="premium-form-row">
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="zip">Zip / Postal Code <span class="premium-required">*</span></label>
                                <input type="text" id="zip" name="zip" class="premium-form-input" placeholder="10001" required>
                                <div class="premium-form-error">Zip code is required</div>
                            </div>
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="country">Country <span class="premium-required">*</span></label>
                                <select id="country" name="country" class="premium-form-select" required>
                                    <option value="US" selected>United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="GB">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                    <option value="DE">Germany</option>
                                    <option value="FR">France</option>
                                    <option value="IT">Italy</option>
                                    <option value="ES">Spain</option>
                                    <option value="JP">Japan</option>
                                    <option value="BR">Brazil</option>
                                    <option value="MX">Mexico</option>
                                    <option value="IN">India</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details (Stripe) -->
                    <div class="premium-form-card">
                        <h2 class="premium-form-card-title">
                            <svg viewBox="0 0 24 24">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2" />
                                <line x1="1" y1="10" x2="23" y2="10" />
                            </svg>
                            Payment Details
                        </h2>
                        <div class="premium-form-row premium-form-row--single">
                            <div class="premium-form-group">
                                <label class="premium-form-label" for="cardName">Name on Card <span class="premium-required">*</span></label>
                                <input type="text" id="cardName" name="cardName" class="premium-form-input" placeholder="John Doe" required>
                                <div class="premium-form-error">Name on card is required</div>
                            </div>
                        </div>
                        <div class="premium-form-row premium-form-row--single">
                            <div class="premium-form-group">
                                <label class="premium-form-label">Card Details <span class="premium-required">*</span></label>
                                <div id="card-element" class="StripeElement"></div>
                                <div id="card-errors" role="alert"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Submit -->
                    <div class="premium-form-card">
                        <div class="premium-form-checkbox-group">
                            <input type="checkbox" id="terms" name="terms" class="premium-form-checkbox" required>
                            <label class="premium-form-checkbox-label" for="terms">
                                I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                                <span class="premium-required">*</span>
                            </label>
                        </div>
                        <div class="premium-form-checkbox-group">
                            <input type="checkbox" id="newsletter" name="newsletter" class="premium-form-checkbox">
                            <label class="premium-form-checkbox-label" for="newsletter">
                                Subscribe to our newsletter for exclusive offers and new releases
                            </label>
                        </div>

                        <button type="submit" class="premium-btn premium-btn--gold" id="submit-button">
                            Place Order — ${{ number_format($total, 2) }}
                        </button>
                        <a href="{{ url('cart') }}" class="premium-btn premium-btn--outline">Back to Cart</a>
                    </div>
                </form>

                <!-- Order Summary Sidebar -->
                <aside class="premium-checkout-summary">
                    <h2 class="premium-checkout-summary-title">Order Summary</h2>

                    <div class="premium-checkout-summary-items">
                        @php $displayCount = 0; @endphp
                        @forelse($cartItems as $item)
                            @php
                                $displayCount += $item->quantity ?? 1;
                                $product = $item->product ?? ($item->book ?? null);
                            @endphp
                            @if ($product)
                                <div class="premium-checkout-summary-item">
                                    <div class="premium-checkout-summary-item-image">
                                        <div class="premium-image-placeholder">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                                            </svg>
                                        </div>
                                        <span class="premium-checkout-summary-item-qty">{{ $item->quantity ?? 1 }}</span>
                                    </div>
                                    <div class="premium-checkout-summary-item-info">
                                        <div class="premium-checkout-summary-item-name">{{ $product->title }}</div>
                                        <div class="premium-checkout-summary-item-book">${{ number_format($product->price, 2) }} each</div>
                                    </div>
                                    <div class="premium-checkout-summary-item-price">
                                        ${{ number_format($item->total_price ?? $product->price * ($item->quantity ?? 1), 2) }}
                                    </div>
                                </div>
                            @endif
                        @empty
                            <p style="color: #aaa;">Your cart is empty.</p>
                        @endforelse
                    </div>

                    <div class="premium-checkout-summary-divider"></div>

                    <!-- Promo Code Section -->
                    <div class="promo-code-section">
                        <label class="form-label">Promo Code</label>
                        <div class="input-group">
                            <input type="text" id="promo-code-input" class="form-control" placeholder="Enter code" style="text-transform: uppercase;">
                            <button type="button" class="btn btn-outline-gold" id="apply-promo-btn">Apply</button>
                        </div>
                        <div id="promo-message" class="mt-2"></div>
                        <div id="applied-promo-badge" class="mt-2" style="display: none;">
                            <span class="promo-applied-badge">
                                <span id="applied-code-text"></span>
                                <button type="button" id="remove-promo-btn">&times;</button>
                            </span>
                        </div>
                    </div>

                    <div class="premium-checkout-summary-divider"></div>

                    <!-- Price Breakdown -->
                    <div class="premium-checkout-summary-row">
                        <span class="premium-checkout-summary-label">Subtotal ({{ $displayCount }} items)</span>
                        <span class="premium-checkout-summary-value" id="summary-subtotal">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="premium-checkout-summary-row" id="discount-row" style="display: none;">
                        <span class="premium-checkout-summary-label" style="color: #27ae60;">Discount (<span id="discount-percent">0</span>%)</span>
                        <span class="premium-checkout-summary-value" style="color: #27ae60;" id="discount-amount">-$0.00</span>
                    </div>

                    <div class="premium-checkout-summary-row">
                        <span class="premium-checkout-summary-label">Shipping</span>
                        <span class="premium-checkout-summary-value" style="color: #27ae60; font-weight: 600;">Free</span>
                    </div>

                    <div class="premium-checkout-summary-divider"></div>

                    <div class="premium-checkout-summary-row premium-checkout-summary-row--total">
                        <span class="premium-checkout-summary-label">Total</span>
                        <span class="premium-checkout-summary-value" id="summary-total">${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="premium-checkout-secure">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        Your payment information is encrypted and secure via Stripe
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

    <!-- Stripe JS -->
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const stripe = Stripe('{{ config('services.stripe.key') }}');
        const elements = stripe.elements();
        const cardElement = elements.create('card', {
            style: {
                base: {
                    color: '#ffffff',
                    fontFamily: 'Poppins, sans-serif',
                    fontSize: '16px',
                    '::placeholder': { color: '#888' },
                },
                invalid: { color: '#e74c3c' },
            },
        });
        cardElement.mount('#card-element');

        const form = document.getElementById('premiumCheckoutForm');
        const submitBtn = document.getElementById('submit-button');
        const cardErrors = document.getElementById('card-errors');
        const clientSecret = '{{ $paymentIntent->client_secret }}';

        const promoInput = document.getElementById('promo-code-input');
        const applyBtn = document.getElementById('apply-promo-btn');
        const removeBtn = document.getElementById('remove-promo-btn');
        const promoMessage = document.getElementById('promo-message');
        const discountRow = document.getElementById('discount-row');
        const discountPercent = document.getElementById('discount-percent');
        const discountAmount = document.getElementById('discount-amount');
        const summaryTotal = document.getElementById('summary-total');
        const totalField = document.getElementById('total-field');
        const promoCodeField = document.getElementById('promo-code-field');
        const appliedBadge = document.getElementById('applied-promo-badge');
        const appliedCodeText = document.getElementById('applied-code-text');
        const paymentIntentId = document.getElementById('payment-intent-id').value;

        let originalTotal = parseFloat(document.getElementById('subtotal-field').value);
        let currentPromo = null;

        function showPromoMessage(text, type) {
            promoMessage.textContent = text;
            const colors = { success: '#27ae60', danger: '#e74c3c', muted: '#888' };
            promoMessage.style.color = colors[type] || '#888';
            promoMessage.style.fontWeight = type === 'success' ? '600' : '500';
        }

        // Apply Promo
        document.getElementById('apply-promo-btn').addEventListener('click', async function() {
            const code = document.getElementById('promo-code-input').value.trim().toUpperCase();
            if (!code) {
                showPromoMessage('Please enter a promo code.', 'danger');
                return;
            }

            applyBtn.disabled = true;
            applyBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            try {
                const response = await fetch('{{ route('checkout.validate-promo') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code,
                        payment_intent_id: paymentIntentId,
                        subtotal: originalTotal
                    })
                });

                const data = await response.json();

                if (response.ok && data.valid) {
                    currentPromo = data;

                    discountPercent.textContent = data.discount_percent;
                    discountAmount.textContent = '-$' + data.discount_amount.toFixed(2);
                    summaryTotal.textContent = '$' + data.new_total.toFixed(2);
                    totalField.value = data.new_total;

                    // Set hidden input
                    document.getElementById('promo-code-field').value = data.promo_code;
                    // Store in localStorage as backup
                    localStorage.setItem('papa_promo', JSON.stringify(data));

                    discountRow.style.display = 'flex';
                    appliedCodeText.textContent = data.promo_code;
                    appliedBadge.style.display = 'block';

                    promoInput.value = '';
                    promoInput.disabled = true;
                    applyBtn.style.display = 'none';

                    submitBtn.textContent = 'Place Order — $' + data.new_total.toFixed(2);
                    showPromoMessage(`${data.discount_percent}% off applied!`, 'success');
                } else {
                    showPromoMessage(data.message || 'Invalid promo code.', 'danger');
                }
            } catch (err) {
                showPromoMessage('Something went wrong. Try again.', 'danger');
            } finally {
                applyBtn.disabled = false;
                applyBtn.textContent = 'Apply';
            }
        });

        // Remove Promo
        removeBtn.addEventListener('click', async function() {
            if (!currentPromo) return;

            summaryTotal.textContent = '$' + originalTotal.toFixed(2);
            totalField.value = originalTotal;
            promoCodeField.value = '';
            localStorage.removeItem('papa_promo');

            discountRow.style.display = 'none';
            appliedBadge.style.display = 'none';

            promoInput.disabled = false;
            promoInput.value = '';
            applyBtn.style.display = 'block';

            submitBtn.textContent = 'Place Order — $' + originalTotal.toFixed(2);

            try {
                await fetch('{{ route('checkout.validate-promo') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: 'RESET',
                        payment_intent_id: paymentIntentId,
                        subtotal: originalTotal
                    })
                });
            } catch (e) {
                console.error('Failed to reset payment intent', e);
            }

            currentPromo = null;
            showPromoMessage('Promo code removed.', 'muted');
        });

        // Form Submission
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            let isValid = true;
            form.querySelectorAll('.premium-form-input--error').forEach(el => el.classList.remove('premium-form-input--error'));
            form.querySelectorAll('.premium-form-error').forEach(el => el.style.display = 'none');
            cardErrors.style.display = 'none';
            cardErrors.textContent = '';

            form.querySelectorAll('[required]').forEach(function(field) {
                if (field.type === 'checkbox') {
                    if (!field.checked) {
                        isValid = false;
                        field.parentElement.style.color = '#e74c3c';
                    } else {
                        field.parentElement.style.color = '';
                    }
                } else {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('premium-form-input--error');
                        const err = field.parentElement.querySelector('.premium-form-error');
                        if (err) err.style.display = 'block';
                    }
                }
            });

            if (!isValid) return;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: document.querySelector('input[name="cardName"]').value,
                    }
                }
            });

            if (error) {
                cardErrors.textContent = error.message;
                cardErrors.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Place Order — $' + parseFloat(totalField.value).toFixed(2);
                return;
            }

            if (paymentIntent.status === 'succeeded') {
                const formData = new FormData(form);
                formData.append('stripe_payment_intent_id', paymentIntent.id);

                // BULLETPROOF PROMO: Try currentPromo, then localStorage, then hidden field
                let promoToSend = null;
                if (currentPromo && currentPromo.promo_code) {
                    promoToSend = currentPromo.promo_code;
                } else {
                    const saved = localStorage.getItem('papa_promo');
                    if (saved) {
                        try {
                            const parsed = JSON.parse(saved);
                            promoToSend = parsed.promo_code;
                        } catch(e) {}
                    }
                }
                if (!promoToSend) {
                    promoToSend = document.getElementById('promo-code-field').value;
                }
                if (promoToSend) {
                    formData.set('promo_code', promoToSend);
                }

                fetch('{{ route('checkout.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok || !data.success) {
                        throw new Error(data.error || 'Server error ' + res.status);
                    }
                    return data;
                })
                .then(data => {
                    localStorage.removeItem('papa_promo');
                    window.location.href = data.redirect;
                })
                .catch(err => {
                    alert(err.message);
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Place Order — $' + parseFloat(totalField.value).toFixed(2);
                });
            }
        });
    </script>
</body>
</html>
