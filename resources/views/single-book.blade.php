<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} {{ $book->subtitle }} | Papa Oro Minatore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Book.css') }}">
</head>

<body>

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
                    <li class="nav-item"><a class="nav-link active" href="{{ url('books') }}">Books</a></li>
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

    @php
        $isAvailable = strtolower($book->status ?? 'coming_soon') === 'available';
        $themes = is_array($book->themes) ? $book->themes : json_decode($book->themes, true) ?? [];
        $coverPath = $book->cover_image
            ? asset('storage/' . $book->cover_image)
            : asset('assets/images/book' . ($book->book_number ?? $book->id) . '.jpg');
    @endphp

    <!-- Detail Hero -->
    <section class="hero-section-book" style="min-height:40vh; padding-top:140px; padding-bottom:40px;">
        <div class="container text-center position-relative" style="z-index:2;">
            <span class="gold-label">Book {{ str_pad($book->book_number ?? $book->id, 2, '0', STR_PAD_LEFT) }}</span>
            <h1 class="hero-title" style="font-size:3rem;">
                {{ $book->title }}<br>
                <span class="gold-label hero-title-g">{{ $book->subtitle }}</span>
            </h1>
        </div>
    </section>

    <!-- Book Detail -->
    <div class="booksContainer mt-4 mb-5 deco-section">
        <div class="container">
            <div class="book-promo-section" style="max-width:1000px;">
                <div class="book-promo-row" style="flex-direction:column;">

                    <!-- Cover -->
                    <div class="book-cover-side"
                        style="flex:0 0 100%; max-width:100%; border-right:none; border-bottom:1px solid var(--border);">
                        <div class="book-cover-wrapper">
                            <div class="book-cover">
                                <img class="book-img" src="{{ $coverPath }}" alt="{{ $book->title }}">
                            </div>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="promo-side" style="flex:0 0 100%; max-width:100%;">
                        <div class="promo-divider"></div>

                        <div class="promo-content-row" style="flex-direction:column;">
                            <div class="promo-text-col">
                                <p class="promo-description" style="font-size:1.05rem;">
                                    {{ $book->description ?? $book->short_description }}
                                </p>
                            </div>

                            @if ($isAvailable)
                                <div class="promo-buttons-col" style="flex:0 0 auto; margin-top:20px;">
                                    <div class="availability">
                                        <span class="availability-dot"></span>
                                        <span class="availability-text">Available Now</span>
                                    </div>
                                    <a href="{{ $book->buy_link ?? '#' }}" target="_blank" class="btn-gold">Buy
                                        Now</a>
                                    <a href="{{ url('books') }}" class="btn-outline-gold">Back to Collection</a>
                                </div>
                            @else
                                <div class="coming-soon-panel" style="min-height:260px; margin-top:20px;">
                                    <div class="coming-soon-content-book">
                                        <div class="coming-soon-text-book">Coming<br>Soon</div>
                                        <div class="coming-soon-line"></div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="themes-row mt-4">
                            @foreach ($themes as $theme)
                                <span class="theme-tag">{{ $theme }}</span>
                            @endforeach
                        </div>

                        @if ($book->age_range)
                            <div class="mt-3" style="font-size:13px; color:var(--muted);">
                                <strong style="color:var(--gold);">Age Range:</strong> {{ $book->age_range }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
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

</body>

</html>
