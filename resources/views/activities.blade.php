<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Activities & Resources | Papa Oro Minatore</title>

    <meta name="description"
        content="Explore coloring pages, printable activities, teacher resources, reading guides, and fun downloads from the Papa Oro Minatore book series.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Activities.css') }}">

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-custom-navbar">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand nav-premium-brand" href="{{ url('/') }}">
                <span class="nav-brand-title">Papa Oro Minatore</span>
                <span class="nav-brand-subtitle">The Little Gold Particles</span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">

                <!-- Menu -->
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('books') }}">Books</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('activities') }}">Activities</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('characters') }}">Characters</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('about') }}">Author</a>
                    </li>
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

    <section class="activities-coming-soon-page">
        <div class="container">

            <div class="activities-coming-soon-content text-center">

                <span class="activities-gold-label">
                    New Adventure Ahead
                </span>

                <h1 class="activities-coming-soon-title">
                    Something Magical Is Coming Soon
                </h1>

                <p class="activities-coming-soon-text mx-auto">
                    We're preparing exciting new stories, activities, and treasures
                    from the world of Papa Oro Minatore. Check back soon for the next
                    adventure beneath the mountains.
                </p>

                <div class="activities-coming-soon-divider"></div>

                <div class="activities-coming-soon-glow">
                    ✨
                </div>

                <a href="{{ url('/') }}" class="btn btn-gold mt-4">
                    Back To Home
                </a>

            </div>

        </div>
    </section>

    <!-- WHAT'S ON THE HORIZON — DYNAMIC -->
    <section class="activities-horizon-section">
        <div class="container">
            <h2 class="activities-section-title">What's On The Horizon?</h2>
            <p class="activities-horizon-subtitle">
                Fun learning activities for the whole family.
            </p>
            <div class="activities-horizon-divider"></div>

            <div class="activities-horizon-grid">
                @forelse($activities as $activity)
                    <div class="activities-horizon-card" id="activity-{{ $activity->slug }}">
                        <div class="activities-horizon-scene">
                            @if ($activity->image)
                                <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->name }}">
                            @else
                                @php
                                    $color1 = substr(md5($activity->name), 0, 6);
                                    $color2 = substr(md5($activity->name . 'x'), 0, 6);
                                @endphp
                                <div
                                    style="display:flex;align-items:center;justify-content:center;height:100%;background:linear-gradient(135deg,#{{ $color1 }},#{{ $color2 }});">
                                    <span
                                        style="font-family:'Cinzel',serif;font-size:2.5rem;font-weight:700;color:#fff;">{{ $activity->initials }}</span>
                                </div>
                            @endif
                        </div>
                        <h3>{{ $activity->name }}</h3>
                        <p>{{ $activity->short_description }}</p>

                        @if ($activity->status === 'active')
                            {{-- ACTIVE: Show Explore More button --}}
                            <a href="{{ route('shop') }}?category={{ $activity->slug }}"
                                class="activities-card-btn">Explore More</a>
                        @else
                            {{-- COMING SOON: Show badge --}}
                            <div class="activities-horizon-soon">
                                <span class="activities-horizon-soon-dot"></span>
                                <span class="activities-horizon-soon-text">Coming Soon</span>
                                <span class="activities-horizon-soon-dot"></span>
                            </div>
                        @endif
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; color: #a0a0c0; padding: 40px;">
                        <p>No activities available yet. Check back soon!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FOOTER -->

    <footer class="footer-footer">

        <div class="footer-footer-container">

            <div class="footer-footer-brand">

                <div class="footer-footer-logo">
                </div>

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

                <p>
                    Get updates on new books, activities,
                    printables and special surprises.
                </p>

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
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/activities.js') }}"></script>

</body>

</html>
