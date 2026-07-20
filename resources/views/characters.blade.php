use Illuminate\Support\Facades\Route;
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meet The Characters | Papa Oro Minatore</title>

    <meta name="description"
        content="Meet Papa Oro, Luco, Glimma, and Crystal—the magical characters from the Papa Oro Minatore children's book series.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/Characters.css') }}">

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

    <section class="characters-coming-soon-page">
        <div class="container">

            <div class="characters-coming-soon-content text-center">

                <span class="characters-gold-label">
                    New Characters Ahead
                </span>

                <h1 class="characters-coming-soon-title">
                    Something Magical Is Coming Soon
                </h1>

                <p class="characters-coming-soon-text mx-auto">
                    We're preparing exciting new stories, activities, and treasures
                    from the world of Papa Oro Minatore. Check back soon for the next
                    adventure beneath the mountains.
                </p>

                <div class="characters-coming-soon-divider"></div>

                <div class="characters-coming-soon-glow">
                    ✨
                </div>

                <a href="{{ url('/') }}" class="btn btn-gold mt-4">
                    Back To Home
                </a>

            </div>

        </div>
    </section>

    <!-- ==========================================
     DYNAMIC CHARACTER GRID
========================================== -->
    <section class="characters-main">
        <section class="characters-title-section">
            <div class="container">
                <h1 class="characters-main-title">The Little Gold Particles</h1>
                <p class="characters-main-subtitle">
                    Four unique friends, one extraordinary journey beneath the mountains.
                </p>
                <div class="characters-title-divider"></div>
            </div>
        </section>

        <section class="characters-grid-section">
            <div class="container">
                <div class="characters-grid">
                    @forelse($characters as $character)
                        <div class="characters-card" id="character-{{ $character->slug }}">

                            @if ($character->status === 'coming_soon')
                                {{-- Coming Soon Animation --}}
                                <div class="characters-card-coming">
                                    <div class="characters-coming-glow"></div>
                                    <div class="characters-coming-sparkles">
                                        @for ($i = 1; $i <= 12; $i++)
                                            <span class="characters-sparkle s{{ $i }}">✦</span>
                                        @endfor
                                    </div>
                                    <div class="characters-coming-content">
                                        <span class="characters-coming-text">Coming Soon</span>
                                    </div>
                                </div>
                            @elseif($character->image)
                                {{-- Active with Image --}}
                                <div class="characters-card-image"
                                    onclick="openCharModal('{{ asset('storage/' . $character->image) }}', '{{ $character->name }}')">
                                    <img src="{{ asset('storage/' . $character->image) }}"
                                        alt="{{ $character->name }}">
                                </div>
                            @else
                                {{-- Active but no image --}}
                                @php
                                    $color1 = substr(md5($character->name), 0, 6);
                                    $color2 = substr(md5($character->name . 'x'), 0, 6);
                                @endphp
                                <div class="characters-card-image"
                                    style="background: linear-gradient(135deg, #{{ $color1 }}, #{{ $color2 }});">
                                    <span
                                        style="font-family:'Cinzel',serif; font-size:3rem; font-weight:700; color:#fff;">
                                        {{ $character->initials }}
                                    </span>
                                </div>
                            @endif

                            <h3 class="characters-card-name">{{ $character->name }}</h3>
                            <span class="characters-card-role">{{ $character->role }}</span>
                            <p class="characters-card-desc">
                                {{ $character->bio ?? 'Discover the magic of ' . $character->name . ' in the world beneath the mountain.' }}
                            </p>
                        </div>
                    @empty
                        <div class="text-center" style="grid-column: 1 / -1; color: #a0a0c0; padding: 40px;">
                            <p>No characters available yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </section>

    <!-- ==========================================
         SECTION 2 — ABOUT THE GROUP
    ========================================== -->

    <section class="characters-about-section">

        <div class="container">

            <div class="characters-about-grid">

                <!-- Left — Underwater Particle Illustration -->
                <div class="characters-about-art">

                    <!-- Light rays -->
                    <div class="characters-art-ray r1"></div>
                    <div class="characters-art-ray r2"></div>
                    <div class="characters-art-ray r3"></div>
                    <div class="characters-art-ray r4"></div>
                    <div class="characters-art-ray r5"></div>

                    <!-- Water line -->
                    <div class="characters-art-waterline"></div>

                    <!-- Surface particles -->
                    <div class="characters-art-particle p1"></div>
                    <div class="characters-art-particle p2"></div>
                    <div class="characters-art-particle p3"></div>

                    <!-- Underwater particles -->
                    <div class="characters-art-particle p4"></div>
                    <div class="characters-art-particle p5"></div>
                    <div class="characters-art-particle p6"></div>
                    <div class="characters-art-particle p7"></div>
                    <div class="characters-art-particle p8"></div>
                    <div class="characters-art-particle p9"></div>
                    <div class="characters-art-particle p10"></div>

                    <!-- Tiny dots -->
                    <div class="characters-art-dot d1"></div>
                    <div class="characters-art-dot d2"></div>
                    <div class="characters-art-dot d3"></div>
                    <div class="characters-art-dot d4"></div>
                    <div class="characters-art-dot d5"></div>
                    <div class="characters-art-dot d6"></div>

                    <!-- Bubbles -->
                    <div class="characters-art-bubble b1"></div>
                    <div class="characters-art-bubble b2"></div>
                    <div class="characters-art-bubble b3"></div>

                    <!-- Rock silhouettes -->
                    <div class="characters-art-rock"></div>

                </div>

                <!-- Right — Text -->
                <div>
                    <h2 class="characters-about-title">About <span>The Group</span></h2>

                    <p class="characters-about-text">
                        Together, Oriella, Emmyora, Aurexi, and Maddira form an unbreakable team. Each one brings a
                        different strength — courage, wisdom, strategy, and creativity — and it's only by working
                        together that they can navigate the wonders and dangers of the world beneath the mountain.
                    </p>

                    <p class="characters-about-text">
                        Their bond grows stronger with every adventure, reminding young readers that the greatest
                        discoveries are made not alone, but side by side with friends who believe in each other.
                    </p>

                    <a href="#" class="characters-about-btn">Read Their Stories</a>
                </div>

            </div>

        </div>

    </section>


    <!-- ADVENTURE TEAM -->

    <section class="section-padding">

        <div class="container">

            <div class="team-banner">

                <h2>
                    The Adventure Team
                </h2>

                <p>

                    Different personalities. One magical mission.

                    Together they explore crystal caverns, hidden rivers, ancient lantern halls, and mysteries buried
                    deep beneath the mountains.

                </p>

                <a href="{{ url('books') }}" class="btn btn-gold mt-3">
                    Explore The Books
                </a>

            </div>

        </div>

    </section>

    <!-- Image Modal -->
    <div id="imageModal" class="char-modal" onclick="closeCharModal()">
        <span class="char-modal-close">&times;</span>
        <img class="char-modal-img" id="modalImg">
        <div class="char-modal-caption" id="modalCaption"></div>
    </div>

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
    <script src="{{ asset('assets/js/character.js') }}"></script>

    <script>
        function openCharModal(src, name) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImg');
            const caption = document.getElementById('modalCaption');

            modal.style.display = 'block';
            img.src = src;
            caption.textContent = name;

            document.body.style.overflow = 'hidden'; // Prevent background scroll
        }

        function closeCharModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCharModal();
            }
        });
    </script>

</body>

</html>
