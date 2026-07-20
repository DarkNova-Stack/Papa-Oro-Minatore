<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Papa Oro Minatore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        :root {
            --bg: #0f0c08;
            --bg-card: #1a140d;
            --gold: #ffd33f;
            --gold-light: #ffe98a;
            --border: rgba(255, 211, 63, 0.08);
            --muted: #a89a88;
        }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            color: #f1e6d8;
        }

        .shop-hero {
            padding: 140px 0 50px;
            text-align: center;
            background: linear-gradient(180deg, #0a0e27 0%, var(--bg) 100%);
            position: relative;
        }

        .shop-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 30%, rgba(255, 211, 63, 0.06) 0%, transparent 70%);
            pointer-events: none;
        }

        .shop-hero h1 {
            font-family: 'Cinzel', serif;
            font-size: 2.8rem;
            color: var(--gold);
            margin-bottom: 10px;
            position: relative;
        }

        .shop-hero p {
            color: var(--muted);
            font-size: 1.05rem;
            max-width: 550px;
            margin: 0 auto;
            position: relative;
        }

        .shop-hero-divider {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 20px auto 0;
            border-radius: 2px;
            box-shadow: 0 0 15px rgba(255, 211, 63, 0.4);
        }

        .category-bar {
            background: #14100a;
            border-bottom: 1px solid var(--border);
            padding: 20px 0;
            position: sticky;
            top: 65px;
            z-index: 99;
        }

        .category-chips {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-chip {
            padding: 10px 24px;
            border-radius: 50px;
            border: 1px solid rgba(255, 211, 63, 0.15);
            background: transparent;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            font-family: 'Poppins', sans-serif;
            white-space: nowrap;
        }

        .category-chip:hover {
            border-color: rgba(255, 211, 63, 0.4);
            color: var(--gold);
            background: rgba(255, 211, 63, 0.04);
        }

        .category-chip.active {
            background: linear-gradient(135deg, var(--gold), #f59e0b);
            border-color: transparent;
            color: #1a140d;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.3);
        }

        .product-filters {
            padding: 30px 0;
            background: var(--bg);
        }

        .filters-row {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .filter-search {
            position: relative;
            flex: 1;
            min-width: 260px;
            max-width: 400px;
        }

        .filter-search input {
            width: 100%;
            padding: 12px 18px 12px 44px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #f1e6d8;
            font-size: 14px;
            transition: all 0.2s;
        }

        .filter-search input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(255, 211, 63, 0.08);
        }

        .filter-search svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b5e4e;
            width: 18px;
            height: 18px;
        }

        .filter-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 12px 36px 12px 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: #f1e6d8;
            font-size: 13px;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236b5e4e' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            font-family: 'Poppins', sans-serif;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--gold);
        }

        .products-section {
            padding: 20px 0 100px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .product-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s;
            display: flex;
            flex-direction: column;
            text-align: center;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 40px rgba(255, 211, 63, 0.15);
            border-color: rgba(255, 211, 63, 0.25);
        }

        .product-card.hidden {
            display: none;
        }

        .product-image {
            height: 200px;
            width: 100%;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
            background: linear-gradient(180deg, #1a1a4e 0%, #0f0f3a 100%);
            cursor: pointer;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: 0.4s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
        }

        .product-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            z-index: 2;
        }

        .product-badge.bestseller {
            background: linear-gradient(135deg, var(--gold), #f59e0b);
            color: #1a140d;
        }

        .product-badge.new {
            background: rgba(47, 166, 210, 0.15);
            color: #2fa6d2;
            border: 1px solid rgba(47, 166, 210, 0.3);
        }

        .product-info {
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-category-tag {
            font-size: 11px;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            margin-bottom: 8px;
            opacity: 0.7;
        }

        .product-title {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--gold);
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .product-desc {
            color: var(--muted);
            font-size: 0.85rem;
            line-height: 1.6;
            margin-bottom: 16px;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
        }

        .product-type {
            font-size: 11px;
            padding: 4px 12px;
            border-radius: 50px;
            background: rgba(255, 211, 63, 0.06);
            color: var(--gold);
            border: 1px solid rgba(255, 211, 63, 0.12);
            text-transform: uppercase;
        }

        .product-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--gold), #f59e0b);
            color: #1a140d;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
        }

        .product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.35);
        }

        .results-count {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .results-count span {
            color: var(--gold);
            font-weight: 700;
        }

        .products-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 80px 20px;
            color: #6b5e4e;
        }

        .products-empty h3 {
            font-family: 'Cinzel', serif;
            color: var(--gold);
            margin-bottom: 12px;
            font-size: 1.5rem;
        }

        /* ===== IMAGE MODAL ===== */
        .dash-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            padding-top: 60px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(15, 12, 8, 0.95);
            backdrop-filter: blur(8px);
        }

        .dash-modal-close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: var(--gold);
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10000;
            transition: color 0.2s;
        }

        .dash-modal-close:hover {
            color: #fff;
        }

        .dash-modal-img {
            margin: auto;
            display: block;
            max-width: 85%;
            max-height: 80vh;
            border-radius: 16px;
            box-shadow: 0 0 60px rgba(255, 211, 63, 0.2);
            border: 2px solid rgba(255, 211, 63, 0.15);
        }

        .dash-modal-title {
            color: var(--gold);
            text-align: center;
            margin-top: 16px;
            font-size: 20px;
            font-weight: 600;
            font-family: 'Cinzel', serif;
        }

        .dash-modal-price {
            color: #fff;
            text-align: center;
            margin-top: 8px;
            font-size: 18px;
            font-weight: 700;
        }

        @media (max-width: 992px) {
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .shop-hero h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .products-grid {
                grid-template-columns: 1fr;
                max-width: 380px;
                margin: 0 auto;
            }

            .filters-row {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-search {
                max-width: 100%;
            }

            .filter-group {
                justify-content: center;
            }

            .category-chips {
                justify-content: flex-start;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 10px;
            }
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

    <!-- HERO -->
    <section class="shop-hero">
        <div class="container">
            <h1>Magical Resources</h1>
            <p>Explore coloring pages, treasure hunts, games, and more from the world of Papa Oro.</p>
            <div class="shop-hero-divider"></div>
        </div>
    </section>

    <!-- CATEGORY FILTERS -->
    <section class="category-bar">
        <div class="container">
            <div class="category-chips" id="categoryChips">
                <button class="category-chip active" data-category="all">All</button>
                @foreach ($categories as $category)
                    <button class="category-chip" data-category="{{ $category->slug }}">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PRODUCT FILTERS -->
    <section class="product-filters">
        <div class="container">
            <div class="filters-row">
                <div class="filter-search">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" id="productSearch" placeholder="Search products...">
                </div>
                <div class="filter-group">
                    <select class="filter-select" id="sortFilter">
                        <option value="newest">Newest</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Name A-Z</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- RESULTS COUNT -->
    <div class="container">
        <div class="results-count" id="resultsCount">Loading products...</div>
    </div>

    <!-- PRODUCTS -->
    <div class="products-section">
        <div class="products-grid" id="productsGrid">
            @forelse ($products as $product)
                <div class="product-card" data-category="{{ $product->activity->slug ?? 'uncategorized' }}"
                    data-id="{{ $product->id }}" data-price="{{ $product->price }}"
                    data-name="{{ $product->title }}">

                    <div class="product-image"
                        onclick="openModal('{{ asset('storage/' . $product->preview_image) }}', '{{ $product->title }}', '{{ number_format($product->price, 2) }}')">
                        @if ($product->featured)
                            <span class="product-badge bestseller">Bestseller</span>
                        @endif

                        @if ($product->preview_image)
                            <img src="{{ asset('storage/' . $product->preview_image) }}"
                                alt="{{ $product->title }}">
                        @else
                            @php
                                $color1 = substr(md5($product->title), 0, 6);
                                $color2 = substr(md5($product->title . 'x'), 0, 6);
                            @endphp
                            <div
                                style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#{{ $color1 }},#{{ $color2 }});">
                                <span style="font-family:'Cinzel',serif;font-size:2.5rem;font-weight:700;color:#fff;">
                                    {{ strtoupper(substr($product->title, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="product-info">
                        <div class="product-category-tag">{{ $product->activity->name ?? 'Product' }}</div>
                        <h3 class="product-title">{{ $product->title }}</h3>
                        <p class="product-desc">{{ $product->tags ?? 'Digital download from Papa Oro Minatore.' }}</p>
                        <div class="product-meta">
                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                        </div>
                        <button class="product-btn" onclick="addToCart({{ $product->id }}, this)">
                            <span class="btn-text">Add to Cart</span>
                            <span class="btn-loader" style="display:none;">Adding...</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="products-empty">
                    <h3>No products yet</h3>
                    <p>Check back soon for magical resources!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- IMAGE MODAL -->
    <div id="shopModal" class="dash-modal" onclick="if(event.target === this) closeModal()">
        <span class="dash-modal-close" onclick="closeModal()">&times;</span>
        <img class="dash-modal-img" id="shopModalImg" src="" alt="">
        <p class="dash-modal-title" id="shopModalTitle"></p>
        <p class="dash-modal-price" id="shopModalPrice"></p>
    </div>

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

    <!-- FILTERING SCRIPT + MODAL -->
    <script>
        (function() {
            const chips = document.querySelectorAll('.category-chip');
            const searchInput = document.getElementById('productSearch');
            const sortFilter = document.getElementById('sortFilter');
            const grid = document.getElementById('productsGrid');
            const resultsCount = document.getElementById('resultsCount');
            let currentCategory = 'all';

            const urlParams = new URLSearchParams(window.location.search);
            const preselect = urlParams.get('category');
            if (preselect) {
                chips.forEach(c => {
                    if (c.dataset.category === preselect) {
                        c.classList.add('active');
                        currentCategory = preselect;
                    } else {
                        c.classList.remove('active');
                    }
                });
            }

            function filterAndSort() {
                const query = searchInput.value.toLowerCase();
                const sort = sortFilter.value;
                let cards = Array.from(grid.querySelectorAll('.product-card'));
                let emptyState = grid.querySelector('.products-empty');

                let visible = cards.filter(card => {
                    const cat = card.dataset.category;
                    const name = card.dataset.name.toLowerCase();
                    const matchesCat = currentCategory === 'all' || cat === currentCategory;
                    const matchesSearch = name.includes(query);
                    return matchesCat && matchesSearch;
                });

                visible.sort((a, b) => {
                    if (sort === 'price-low') {
                        return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                    }
                    if (sort === 'price-high') {
                        return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                    }
                    if (sort === 'name') {
                        return a.dataset.name.localeCompare(b.dataset.name);
                    }
                    return parseInt(b.dataset.id) - parseInt(a.dataset.id);
                });

                cards.forEach(c => c.classList.add('hidden'));
                visible.forEach(c => c.classList.remove('hidden'));
                visible.forEach(c => grid.appendChild(c));

                if (emptyState) {
                    emptyState.style.display = visible.length === 0 ? 'block' : 'none';
                    if (visible.length === 0) grid.appendChild(emptyState);
                }

                const chipName = document.querySelector('.category-chip.active')?.textContent || 'All';
                if (resultsCount) {
                    resultsCount.innerHTML =
                        `Showing <span>${visible.length}</span> ${visible.length === 1 ? 'product' : 'products'} in <span>${chipName}</span>`;
                }
            }

            chips.forEach(chip => {
                chip.addEventListener('click', function() {
                    chips.forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                    currentCategory = this.dataset.category;
                    filterAndSort();
                });
            });

            searchInput.addEventListener('input', filterAndSort);
            sortFilter.addEventListener('change', filterAndSort);

            filterAndSort();
        })();

        // Image Modal
        function openModal(src, title, price) {
            document.getElementById('shopModalImg').src = src;
            document.getElementById('shopModalTitle').textContent = title || '';
            document.getElementById('shopModalPrice').textContent = price ? '$' + price : '';
            document.getElementById('shopModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('shopModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        // Add to Cart from Shop
        function addToCart(productId, btn) {
            const text = btn.querySelector('.btn-text');
            const loader = btn.querySelector('.btn-loader');
            text.style.display = 'none';
            loader.style.display = 'inline';

            fetch('/cart/add/' + productId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        text.textContent = 'Added!';
                        text.style.display = 'inline';
                        loader.style.display = 'none';
                        btn.style.background = 'linear-gradient(135deg, #28B79A, #2fa6d2)';

                        // Update navbar badge
                        const badge = document.querySelector('.nav-premium-cart-badge');
                        if (badge) badge.textContent = data.cartCount;

                        setTimeout(() => {
                            text.textContent = 'Add to Cart';
                            btn.style.background = '';
                        }, 2000);
                    }
                })
                .catch(() => {
                    text.textContent = 'Add to Cart';
                    text.style.display = 'inline';
                    loader.style.display = 'none';
                });
        }

        // Update navbar cart count on page load
        fetch('/cart/count')
            .then(r => r.json())
            .then(data => {
                const badge = document.querySelector('.nav-premium-cart-badge');
                if (badge) badge.textContent = data.count;
            });
    </script>

</body>

</html>
