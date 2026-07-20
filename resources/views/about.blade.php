<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About The Author | Papa Oro Minatore</title>

    <meta name="description"
        content="Learn about the author behind Papa Oro Minatore and the inspiration behind the magical underground adventures.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/About_The_Author.css') }}">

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

    <!-- HERO -->
    <div class="author-wrapper">
        <div class="author-overlay"></div>
        <div class="author-top-fade"></div>
        <div class="author-bottom-fade"></div>

        <div class="author-content">
            <p class="author-label">
                <span class="author-label-line"></span>
                About Papa Oro
            </p>

            <h1 class="author-heading">
                Meet
                <span class="author-heading-accent">Papa Oro Minatore</span>
            </h1>

            <p class="author-body">
                The <span class="author-bold">explorer, storyteller, and guide</span> of "The Little Gold
                Particles."
                Papa Oro Minatore has created a wondrous world where tiny golden particles embark on extraordinary
                adventures — a world woven with <span class="author-bold">friendship, courage, and curiosity</span>.
            </p>

            <div class="author-tags">
                <span class="author-tag">Explorer</span>
                <span class="author-tag">Storyteller</span>
                <span class="author-tag">Guide</span>
            </div>

            <div class="author-line"></div>
        </div>
    </div>

    <!-- ABOUT PAGE CARD 1 -->

    <section class="author-about-card1-section">

        <div class="author-about-card1-content">

            <div class="author-about-card1-left">

                <div class="author-about-card1-number">01</div>

                <div class="author-about-card1-text">
                    <h2>The Keeper Of Adventures</h2>

                    <p>
                        <strong>Papa Oro Minatore</strong> has spent a lifetime exploring mountains, rivers, hidden
                        passages, and forgotten treasures.
                    </p>

                    <p>
                        Every journey taught him something new, but the greatest treasure of all was the spark of
                        curiosity found in every little explorer.
                    </p>
                </div>

            </div>

            <div class="author-about-card1-image">
            </div>

        </div>

    </section>

    <!-- ABOUT PAGE CARD 2 -->

    <section class="author-about-card2-section">

        <div class="author-about-card2-content">

            <div class="author-about-card2-left">

                <div class="author-about-card2-number">02</div>

                <div class="author-about-card2-text">
                    <h2>THE WORLD OF THE LITTLE GOLD PARTICLES</h2>

                    <p>
                        In a hidden place deep within the earth, tiny gold particles live, laugh, and learn.
                    </p>

                    <p>
                        They work together, help one another, and set out on adventures to discover the world beyond
                        their home.
                    </p>
                    <p>
                        Each particle is unique, and together, they shine brighter.
                    </p>
                </div>

            </div>

            <div class="author-about-card2-image">
            </div>

        </div>

    </section>

    <!-- ABOUT PAGE CARD 3 -->

    <section class="author-about-card3-section">

        <div class="author-about-card3-content">

            <div class="author-about-card3-left">

                <div class="author-about-card3-number">03</div>

                <div class="author-about-card3-text">
                    <h2>WHY THESE STORIES EXIST</h2>

                    <p>
                        The Little Gold Particles was created to inspire young readers to explore, imagine, and discover
                        the hidden wonders around them.
                    </p>

                    <p>
                        Through every adventure, children learn valuable lessons about friendship, kindness, courage,
                        teamwork, and believing in themselves.
                    </p>
                </div>

            </div>

            <div class="author-about-card3-image">
            </div>

        </div>

    </section>

    <!-- ABOUT PAGE CARD 4 -->

    <section class="author-about-card4-section">

        <div class="author-about-card4-content">

            <div class="author-about-card4-left">

                <div class="author-about-card4-number">04</div>

                <div class="author-about-card4-text">
                    <h2>WHAT PAPA ORO BELIEVES</h2>

                    <p>
                        <strong>Adventure Begins With Curiosity</strong> Every question leads to a new path and a new
                        possibility.
                    </p>

                    <p>
                        <strong>Discovery Comes Through Exploration</strong> The world is full of wonders waiting to be
                        found.
                    </p>
                    <p>
                        <strong>Friendship Makes Every Journey Brighter</strong> Together, we can go further and shine
                        stronger.
                    </p>
                    <p>
                        <strong>Every Child Deserves The Chance To Shine</strong> With encouragement and belief,
                        anything is possible.
                    </p>
                </div>

            </div>

            <div class="author-about-card4-image">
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

</body>

</html>
