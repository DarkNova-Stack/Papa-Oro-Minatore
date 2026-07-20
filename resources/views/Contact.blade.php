<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | Papa Oro Minatore</title>

    <meta name="description"
        content="Contact the author of Papa Oro Minatore for book inquiries, school visits, events, media opportunities, and reader questions.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Contact.css') }}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css"
        integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/bootstrap-icons.svg"
        integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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

    <section class="contact-page">

        <!-- HERO SECTION -->

        <section class="contact-hero">

            <!-- BACKGROUND OVERLAY LAYER -->
            <div class="contact-hero-overlay"></div>

            <div class="container contact-hero-container">

                <div class="row align-items-center">

                    <div class="col-lg-6">

                        <div class="contact-hero-content">

                            <span class="contact-gold-label">
                                Get In Touch
                            </span>

                            <h1 class="contact-hero-title">
                                We'd Love To Hear From You!
                            </h1>

                            <div class="contact-divider"></div>

                            <p class="contact-hero-text">
                                Have a question, message, or idea?
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- MAIN CONTACT CARD -->

        <section class="contact-main-section">
            <div class="container">
                <div class="contact-main-card">
                    <div class="row g-0">

                        <!-- FORM SIDE -->
                        <div class="col-lg-6">
                            <div class="contact-form-side">

                                <h2 class="contact-section-title">Send Us A Message</h2>
                                <div class="contact-divider contact-divider-center"></div>

                                <p class="contact-section-text">
                                    Fill out the form below and Papa Oro will get back to you as soon as possible.
                                </p>

                                <!-- SUCCESS MESSAGE -->
                                @if (session('contact_success'))
                                    <div class="contact-success-msg"
                                        style="color: #ffd33f; font-size: 14px; margin-bottom: 20px; text-align: center;">
                                        {{ session('contact_success') }}
                                    </div>
                                @endif

                                <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
                                    @csrf

                                    <div class="contact-form-group">
                                        <input type="text" name="name" class="contact-input"
                                            placeholder="Your Name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <small
                                                style="color: #ef4444; font-size: 12px; display: block; margin-top: 6px;">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="contact-form-group">
                                        <input type="email" name="email" class="contact-input"
                                            placeholder="Email Address" value="{{ old('email') }}" required>
                                        @error('email')
                                            <small
                                                style="color: #ef4444; font-size: 12px; display: block; margin-top: 6px;">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="contact-form-group">
                                        <input type="text" name="subject" class="contact-input"
                                            placeholder="Subject" value="{{ old('subject') }}">
                                    </div>

                                    <div class="contact-form-group">
                                        <textarea name="message" class="contact-textarea" placeholder="Your Message" required rows="5">{{ old('message') }}</textarea>
                                        @error('message')
                                            <small
                                                style="color: #ef4444; font-size: 12px; display: block; margin-top: 6px;">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="contact-button-wrapper">
                                        <button type="submit" class="btn btn-gold">Send Message</button>
                                    </div>
                                </form>

                                <div class="contact-form-footer">
                                    Thank you! Your message helps keep the adventure going.
                                </div>

                            </div>
                        </div>

                        <!-- CONTACT INFO SIDE -->
                        <div class="col-lg-6">
                            <div class="contact-info-side">

                                <h2 class="contact-section-title">Other Ways To Connect</h2>
                                <div class="contact-divider contact-divider-center"></div>

                                <div class="contact-info-list">

                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                        <div class="contact-info-content">
                                            <h4>General Inquiries</h4>
                                            <p>Questions about the books, characters or Papa Oro's magical world.</p>
                                            <span>hello@papaorominatore.com</span>
                                        </div>
                                    </div>

                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                        <div class="contact-info-content">
                                            <h4>Educators & Libraries</h4>
                                            <p>Classroom resources, reading programs and library partnerships.</p>
                                            <span>schools@papaorominatore.com</span>
                                        </div>
                                    </div>

                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="bi bi-heart-fill"></i>
                                        </div>
                                        <div class="contact-info-content">
                                            <h4>Partnerships</h4>
                                            <p>Interested in collaborating with Papa Oro?</p>
                                            <span>partners@papaorominatore.com</span>
                                        </div>
                                    </div>

                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="bi bi-megaphone-fill"></i>
                                        </div>
                                        <div class="contact-info-content">
                                            <h4>Media & Press</h4>
                                            <p>Media interviews, podcasts and speaking opportunities.</p>
                                            <span>media@papaorominatore.com</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

    </section>

    <!-- =========================================
         CONTACT FEATURE CARDS
         ========================================= -->

    <section class="contact-feature-section">

        <div class="container">

            <div class="row g-4">

                <!-- CARD 1 -->

                <div class="col-lg-4">

                    <div class="contact-feature-card">

                        <div class="contact-feature-image">

                            <img src="{{ asset('assets/images/Contact_Card1.jpg') }}" alt="For Parents"
                                class="img-fluid">

                        </div>

                        <div class="contact-feature-content">

                            <h3 class="contact-feature-title">
                                For Parents
                            </h3>

                            <p class="contact-feature-text">

                                Looking for reading recommendations,
                                family activities, or ways to bring
                                the adventures of Papa Oro into
                                everyday life?

                            </p>

                        </div>

                    </div>

                </div>

                <!-- CARD 2 -->

                <div class="col-lg-4">

                    <div class="contact-feature-card">

                        <div class="contact-feature-image">

                            <img src="{{ asset('assets/images/Contact_Card2.jpg') }}" alt="For Educators"
                                class="img-fluid">

                        </div>

                        <div class="contact-feature-content">

                            <h3 class="contact-feature-title">
                                For Educators
                            </h3>

                            <p class="contact-feature-text">

                                Inspire your students through
                                storytelling, exploration,
                                creativity and educational
                                adventures.

                            </p>

                        </div>

                    </div>

                </div>

                <!-- CARD 3 -->

                <div class="col-lg-4">

                    <div class="contact-feature-card">

                        <div class="contact-feature-image">

                            <img src="{{ asset('assets/images/Contact_Card3.jpg') }}" For Fans" class="img-fluid">

                        </div>

                        <div class="contact-feature-content">

                            <h3 class="contact-feature-title">
                                For Fans & Explorers
                            </h3>

                            <p class="contact-feature-text">

                                Share your discoveries,
                                artwork, adventures and
                                favorite Papa Oro moments
                                with us.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =========================================
         STAY CONNECTED SECTION
         ========================================= -->

    <section class="contact-newsletter-section">

        <div class="container">

            <div class="contact-newsletter-card">

                <div class="row align-items-center">

                    <!-- LEFT SIDE -->

                    <div class="col-lg-7">

                        <div class="contact-newsletter-content">

                            <h2 class="contact-newsletter-title">

                                Stay Connected

                            </h2>

                            <p class="contact-newsletter-text">

                                Join Papa Oro's Adventure Club and
                                be the first to hear about new books,
                                upcoming adventures, classroom
                                resources, activities and magical
                                surprises.

                            </p>

                        </div>

                    </div>

                    <!-- RIGHT SIDE -->

                    <div class="col-lg-5">

                        <form class="contact-newsletter-form" method="POST"
                            action="{{ route('newsletter.subscribe') }}">
                            @csrf
                            <input type="hidden" name="source" value="contact">
                            <div class="contact-newsletter-input-wrapper">
                                <input type="email" name="email" class="contact-newsletter-input"
                                    placeholder="Enter your email address" required>
                            </div>
                            <div class="contact-newsletter-button-wrapper">
                                <button type="submit" class="btn btn-gold">Join The Adventure Club</button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =========================================
         END CONTACT PAGE
         ========================================= -->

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
