<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* ==========================================
   NAVBAR
========================================== */

        .nav-custom-navbar {
            background: rgba(15, 12, 8, .92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            transition: var(--transition);
        }

        /* ==========================================
   LOGO
========================================== */

        .nav-premium-brand {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
            text-decoration: none;
        }

        .nav-brand-title {
            color: var(--gold);
            font-family: 'Cinzel', serif;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .nav-brand-subtitle {
            color: var(--gold-light);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: .85;
        }

        /* ==========================================
   ACTIONS
========================================== */

        .nav-navbar-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        /* ==========================================
   CART
========================================== */

        .nav-premium-cart {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;

            padding: 10px 16px;

            border: 1px solid rgba(255, 211, 63, .25);
            border-radius: 50px;

            transition: var(--transition);
        }

        .nav-premium-cart:hover {
            border-color: var(--gold);
            background: rgba(255, 211, 63, .08);
        }

        .nav-premium-cart-icon-wrap {
            position: relative;
        }

        .nav-premium-cart-icon {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: var(--gold);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nav-premium-cart-text {
            color: #fff;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-premium-cart-badge {
            position: absolute;
            top: -7px;
            right: -8px;

            width: 18px;
            height: 18px;

            border-radius: 50%;

            background: var(--gold);
            color: #111;

            font-size: 10px;
            font-weight: 700;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ==========================================
   MOBILE
========================================== */

        @media (max-width: 991px) {

            .nav-navbar-actions {
                margin-top: 20px;
                justify-content: center;
                flex-wrap: wrap;
            }

            .nav-premium-cart {
                justify-content: center;
            }

            .navbar-nav {
                text-align: center;
                margin-top: 20px;
            }
        }
    </style>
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
                        <a class="nav-link" href="{{ url('the-book') }}">Books</a>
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

                    <!-- Login -->
                    <a href="{{ url('login') }}" class="btn btn-outline-gold">
                        Login
                    </a>

                    <!-- Contact -->
                    <a href="{{ url('contact') }}" class="btn btn-gold">
                        Contact
                    </a>

                    <!-- Cart -->
                    <a href="{{ url('cart') }}" class="nav-premium-cart">
                        <div class="nav-premium-cart-icon-wrap">

                            <svg class="nav-premium-cart-icon" viewBox="0 0 24 24">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>

                            <span class="nav-premium-cart-badge">3</span>

                        </div>

                        <span class="nav-premium-cart-text">Cart</span>
                    </a>

                </div>

            </div>

        </div>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>