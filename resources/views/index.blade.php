<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papa Oro Minatore | Where Gold Glows Deep Below</title>
    <meta name="description"
        content="Join Papa Oro Minatore on magical underground adventures filled with glowing gold particles, friendship, wonder and discovery.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Main.css') }}">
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
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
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
                                <svg class="nav-premium-user-icon" viewBox="0 0 24 24"
                                    style="width: 20px; height: 20px; stroke: #ffd33f; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <span class="nav-premium-user-text"
                                style="color: #ffd33f; font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500;">Profile</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-gold" style="margin-left: 12px;">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO + SERIES COMBINED -->
    <section class="hero-series-section">

        <!-- HERO CONTENT -->
        <section class="section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <span class="gold-label">Children's Fantasy Series</span>
                        <h1 class="hero-title">The Little Gold Particles' Journey To The River</h1>
                        <p class="hero-text" style="text-shadow: 2px 2px rgba(60, 60, 60, 1.0); color: white;">
                            Join Papa Oro Minatore and the Little Gold Particles on unforgettable adventures through
                            mountains, rivers, fossils, hidden treasures, and the magical wonders of the world beneath
                            our feet.
                        </p>
                        <div class="hero-buttons">
                            <a href="{{ url('books') }}" class="btn btn-gold btn-lg">Explore The Series</a>
                            <a href="{{ url('characters') }}" class="btn btn-gold btn-lg">Meet Characters</a>
                        </div>
                    </div>
                    <div class="hero-image col-lg-6 text-center">
                        <img src="{{ asset('assets/images/book1.jpg') }}" class="img-fluid hero-book"
                            alt="Papa Oro Minatore Book">
                    </div>
                </div>
            </div>
        </section>

        <!-- SERIES CONTENT (DYNAMIC BOOKS) -->
        <section class="section-padding">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title">The Book Collection</h2>
                    <p class="main-book-para">Four unforgettable adventures through a magical underground world.</p>
                </div>

                <div class="row g-4">
                    @forelse($books as $book)
                        <div class="col-lg-3 col-md-6">
                            <div class="book-card">
                                <div class="book-image">
                                    <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('assets/images/book' . $loop->iteration . '.jpg') }}"
                                        class="img-fluid" alt="{{ $book->title }}">
                                </div>
                                <div class="book-heading">
                                    <h4>{{ $book->title }}</h4>
                                </div>
                                <div class="book-description">
                                    <p>{{ Str::limit($book->description, 150) }}</p>
                                </div>
                                <div class="book-buttons">
                                    @if ($book->status === 'available')
                                        <a href="{{ $book->amazon_link ?? url('books/' . $book->id) }}"
                                            class="btn btn-gold">Buy Now On Amazon</a>
                                        <a href="{{ url('books/' . $book->id) }}" class="btn btn-outline-gold">Read
                                            More</a>
                                    @else
                                        <div class="coming-soon-btn">
                                            <div class="csb-glow"></div>
                                            <div class="csb-particles">
                                                <span class="csb-particle"
                                                    style="left:15%;animation-delay:0s;animation-duration:3s;"></span>
                                                <span class="csb-particle"
                                                    style="left:35%;animation-delay:.6s;animation-duration:3.5s;"></span>
                                                <span class="csb-particle"
                                                    style="left:55%;animation-delay:1.2s;animation-duration:2.8s;"></span>
                                                <span class="csb-particle"
                                                    style="left:75%;animation-delay:.3s;animation-duration:3.2s;"></span>
                                                <span class="csb-particle"
                                                    style="left:25%;animation-delay:1.8s;animation-duration:2.5s;width:2px;height:2px;"></span>
                                                <span class="csb-particle"
                                                    style="left:65%;animation-delay:0.9s;animation-duration:3.8s;width:2px;height:2px;"></span>
                                                <span class="csb-particle"
                                                    style="left:45%;animation-delay:2.2s;animation-duration:2.2s;"></span>
                                                <span class="csb-particle"
                                                    style="left:85%;animation-delay:1.5s;animation-duration:3s;width:2px;height:2px;"></span>
                                            </div>
                                            <div class="csb-content">
                                                <span class="csb-dot"></span>
                                                <span class="csb-text">Coming Soon</span>
                                                <span class="csb-dot"></span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p
                                style="color: #888; font-family: 'Poppins', sans-serif; font-size: 1.2rem; padding: 40px 0;">
                                No books here</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

    </section>

    <!-- CHARACTERS (DYNAMIC) -->
<section class="section-padding character-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Meet The Characters</h2>
        </div>

        <div class="row g-4">
            @forelse($characters as $character)
                <div class="col-lg-3 col-md-6">
                    <div class="character-card text-center">
                        @if($character->status === 'active')
                            {{-- ACTIVE: Show image --}}
                            <img src="{{ asset('storage/' . $character->image) }}"
                                 alt="{{ $character->name }}"
                                 style="width: 140px; height: 140px; object-fit: cover; border-radius: 50%; border: 3px solid var(--gold); margin-bottom: 20px;">
                        @else
                            {{-- COMING SOON: No image, gold box --}}
                            <div class="coming-soon-box" style="margin-bottom: 20px;">Coming Soon</div>
                        @endif
                        <h4>{{ $character->name }}</h4>
                        <p class="characters-card-desc">
                                {{ $character->bio ?? 'Discover the magic of ' . $character->name . ' in the world beneath the mountain.' }}
                            </p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p style="color: #888; font-family: 'Poppins', sans-serif; font-size: 1.2rem; padding: 40px 0;">No characters here</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

    <!-- AUTHOR -->
    <section class="author-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title">About The Author</h2>
                </div>
                <div class="col-lg-7">
                    <p style="text-shadow: 2px 2px rgba(60, 60, 60, 1.0); color: white;">
                        I come from a six-generation mining family and love sharing stories inspired by my life as a
                        parent and grandparent. I write books to bring joy, hope, and timeless lessons to children and
                        families.
                    </p>
                    <a href="{{ url('about') }}" class="btn btn-gold">Read Full Story</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ACTIVITIES (DYNAMIC) -->
    <section class="section-padding activities-alt">
        <div class="container">
            <div class="adventure-grid">
                <div class="row">
                    <h2 class="more-adventures-title">MORE ADVENTURES & FUN COMING SOON!</h2>

                    @forelse($activities as $activity)
                        <div class="col-lg-2">
                            @if ($activity->status === 'active')
                                {{-- ACTIVE: Show image + name --}}
                                <div class="activity-card">
                                    @if ($activity->image)
                                        <div class="activity-icon">
                                            <img src="{{ asset('storage/' . $activity->image) }}"
                                                alt="{{ $activity->name }}">
                                        </div>
                                    @endif
                                    <h3>{{ $activity->name }}</h3>
                                </div>
                            @else
                                {{-- COMING SOON: No image --}}
                                <div class="activity-card"
                                    style="background: rgba(255,211,63,0.06); border: 1px solid rgba(255,211,63,0.2); display: flex; align-items: center; justify-content: center; min-height: 170px;">
                                    <h3
                                        style="color: #d4af37; font-family: 'Cinzel', serif; font-size: 14px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; text-align: center; margin: 0;">
                                        Coming Soon
                                    </h3>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p
                                style="color: #888; font-family: 'Poppins', sans-serif; font-size: 1.2rem; padding: 40px 0;">
                                No activities here</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <a href="{{ url('activities') }}" class="btn btn-gold mt-5">Learn More &#10132;</a>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter-section">
        <div class="container text-center">
            <h2 class="section-title">Join Papa Oro's Adventure Club</h2>
            <p>Get updates on new books, activities, printables and special surprises.</p>

            @if (session('newsletter_success'))
                <div class="alert alert-success mb-3" style="color: #ffd33f; font-size: 14px;">
                    {{ session('newsletter_success') }}</div>
            @endif
            @if (session('newsletter_info'))
                <div class="alert alert-info mb-3" style="color: #a89a88; font-size: 14px;">
                    {{ session('newsletter_info') }}</div>
            @endif

            <form class="newsletter-form" method="POST" action="{{ route('newsletter.subscribe') }}">
                @csrf
                <input type="hidden" name="source" value="website">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn-gold">Subscribe</button>
            </form>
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
    <script defer src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
