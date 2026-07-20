<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Gold Particle Collection | Papa Oro Minatore</title>
    <meta name="description"
        content="Discover all magical Papa Oro Minatore adventures and follow the journey from the First Glow to the Lantern of the Deep.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
                    <li class="nav-item"><a class="nav-link active" href="{{ url('the-book') }}">Books</a></li>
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
    <section class="hero-section-book">
        <div class="hero-line-left"></div>
        <div class="hero-line-right"></div>
        <div class="hero-line-left-2"></div>
        <div class="hero-line-right-2"></div>
        <div class="hero-mountain-left"></div>
        <div class="hero-mountain-right"></div>
        <div class="hero-particles-left">
            <div class="hero-particle" style="left:10%;animation-delay:0s;animation-duration:7s;"></div>
            <div class="hero-particle" style="left:30%;animation-delay:1.2s;animation-duration:5.5s;"></div>
            <div class="hero-particle" style="left:55%;animation-delay:2.5s;animation-duration:8s;"></div>
            <div class="hero-particle" style="left:75%;animation-delay:0.8s;animation-duration:6s;"></div>
            <div class="hero-particle" style="left:45%;animation-delay:3.5s;animation-duration:7.5s;"></div>
            <div class="hero-particle" style="left:85%;animation-delay:4s;animation-duration:6.5s;"></div>
            <div class="hero-particle" style="left:20%;animation-delay:5s;animation-duration:9s;width:3px;height:3px;">
            </div>
            <div class="hero-particle"
                style="left:65%;animation-delay:1.8s;animation-duration:7.2s;width:3px;height:3px;"></div>
        </div>
        <div class="hero-particles-right">
            <div class="hero-particle" style="left:15%;animation-delay:0.5s;animation-duration:6s;"></div>
            <div class="hero-particle" style="left:40%;animation-delay:1.8s;animation-duration:7.5s;"></div>
            <div class="hero-particle" style="left:60%;animation-delay:3s;animation-duration:5s;"></div>
            <div class="hero-particle" style="left:80%;animation-delay:0.3s;animation-duration:8s;"></div>
            <div class="hero-particle" style="left:25%;animation-delay:4.5s;animation-duration:6.5s;"></div>
            <div class="hero-particle" style="left:70%;animation-delay:2s;animation-duration:7s;"></div>
            <div class="hero-particle"
                style="left:50%;animation-delay:5.5s;animation-duration:8.5s;width:3px;height:3px;"></div>
            <div class="hero-particle"
                style="left:35%;animation-delay:3.8s;animation-duration:6.8s;width:3px;height:3px;"></div>
        </div>
        <div class="hero-book-numbers">
            @foreach ($books as $b)
                <span>{{ str_pad($b->book_number ?? $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            @endforeach
        </div>
        <div class="hero-orb"></div>
        <div class="hero-orb-2"></div>
        <div class="hero-side-icons hero-side-left">
            <span class="side-icon" style="top:15%">⛏</span>
            <span class="side-icon" style="top:38%">💎</span>
            <span class="side-icon" style="top:60%">🏔</span>
            <span class="side-icon" style="top:82%">✦</span>
        </div>
        <div class="hero-side-icons hero-side-right">
            <span class="side-icon" style="top:18%">🌊</span>
            <span class="side-icon" style="top:42%">🪨</span>
            <span class="side-icon" style="top:65%">🌿</span>
            <span class="side-icon" style="top:85%">⛏</span>
        </div>
        <div class="hero-compass">
            <span class="compass-n">N</span>
            <span class="compass-s">S</span>
            <span class="compass-e">E</span>
            <span class="compass-w">W</span>
        </div>
        <div class="hero-monogram">P</div>
        <div class="hero-corner hero-corner-tl"></div>
        <div class="hero-corner hero-corner-tr"></div>
        <div class="hero-corner hero-corner-bl"></div>
        <div class="hero-corner hero-corner-br"></div>
        <div class="hero-sparkle hero-sparkle-1"></div>
        <div class="hero-sparkle hero-sparkle-2"></div>
        <div class="hero-sparkle hero-sparkle-3"></div>
        <div class="hero-sparkle hero-sparkle-4"></div>
        <div class="hero-lantern">
            <div class="lantern-body">
                <div class="lantern-glow"></div>
            </div>
            <div class="lantern-handle"></div>
            <div class="lantern-light"></div>
        </div>
        <div class="hero-side-quote">
            <div class="side-quote-mark">"</div>
            <div class="side-quote-text">Where<br>wonder<br>hides</div>
            <div class="side-quote-line"></div>
        </div>
        <div class="hero-dotted-path"></div>
        <div class="container text-center position-relative" style="z-index:2;">
            <span class="gold-label">Book Collection</span>
            <h1 class="hero-title">
                Welcome to the World<br>of<br>
                the Little <span class="gold-label hero-title-g">Gold</span> Particles
            </h1>
            <p class="hero-text mx-auto" style="word-spacing: 10px;">
                Created by Papa Oro Minatore, The Little Gold Particles series follows a group of curious golden
                explorers as they journey through mountains, rivers, caves, fossils, mines, and countless hidden wonders
                beneath the earth. Blending adventure, imagination, science, nature, history, and life lessons, each
                story is designed to
                inspire curiosity, encourage learning, and help young readers discover the world in exciting new ways.
                With new adventures, characters, activities, games, and discoveries still to come, this is only the
                beginning of the journey.
            </p>
        </div>
    </section>

    <!-- BOOKS CONTAINER -->
    <div class="booksContainer mt-5 deco-section">
        <div class="deco-corner deco-tl"></div>
        <div class="deco-corner deco-tr"></div>
        <div class="deco-dot deco-dot-1"></div>
        <div class="deco-dot deco-dot-2"></div>
        <div class="deco-icon deco-icon-pick"></div>
        <div class="deco-line-h"></div>
        <div class="deco-particles-mini deco-particles-left-mini">
            <div class="mini-particle" style="left:20%;animation-delay:0s;"></div>
            <div class="mini-particle" style="left:60%;animation-delay:2s;"></div>
            <div class="mini-particle" style="left:80%;animation-delay:4s;"></div>
        </div>
        <div class="deco-particles-mini deco-particles-right-mini">
            <div class="mini-particle" style="left:30%;animation-delay:1s;"></div>
            <div class="mini-particle" style="left:50%;animation-delay:3s;"></div>
            <div class="mini-particle" style="left:70%;animation-delay:5s;"></div>
        </div>

        <!-- Search Section -->
        <section class="search-section">
            <div class="book-search-container">
                <div class="search-input-wrapper">
                    <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="live-book-search" placeholder="Search books by title or subtitle..."
                        autocomplete="off">
                    <div class="search-spinner" id="search-spinner" style="display: none;">
                        <div class="spinner"></div>
                    </div>
                </div>

                <!-- Dropdown -->
                <div id="search-dropdown" class="search-dropdown-modern" style="display: none;">
                    <div class="dropdown-header">
                        <span>Books</span>
                        <span id="result-count">0 found</span>
                    </div>
                    <div id="dropdown-results-list">
                        <!-- Results injected here -->
                    </div>
                    <div class="dropdown-footer" id="no-results-msg" style="display: none;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20"
                            height="20">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>No books found</span>
                    </div>
                </div>
            </div>
        </section>

        @php
            $decoIcons = ['deco-icon-gem', 'deco-icon-mountain', 'deco-icon-fossil', 'deco-icon-lantern'];
        @endphp

        @forelse($books as $index => $book)
            @php
                $bookNum = $book->book_number ?? $index + 1;
                $bookNumPadded = str_pad($bookNum, 2, '0', STR_PAD_LEFT);
                $isAvailable = strtolower($book->status ?? 'coming_soon') === 'available';
                $decoIcon = $decoIcons[$index % 4];
                $themes = is_array($book->themes) ? $book->themes : json_decode($book->themes, true) ?? [];
                $coverPath = $book->cover_image
                    ? asset('storage/' . $book->cover_image)
                    : asset('assets/images/book' . $bookNum . '.jpg');
            @endphp

            <section id="book-{{ $book->id }}" class="book-card book-item section-padding"
                data-book-slug="{{ $book->id }}">
                <div class="deco-corner deco-tl"></div>
                <div class="deco-corner deco-tr"></div>
                <div class="deco-corner deco-bl"></div>
                <div class="deco-corner deco-br"></div>
                <div class="deco-dot deco-dot-1"></div>
                <div class="deco-dot deco-dot-2"></div>
                <div class="deco-particles-mini deco-particles-left-mini">
                    <div class="mini-particle" style="left:10%;animation-delay:0s;"></div>
                    <div class="mini-particle" style="left:40%;animation-delay:1.5s;"></div>
                    <div class="mini-particle" style="left:70%;animation-delay:3s;"></div>
                </div>
                <div class="deco-particles-mini deco-particles-right-mini">
                    <div class="mini-particle" style="left:20%;animation-delay:0.5s;"></div>
                    <div class="mini-particle" style="left:55%;animation-delay:2s;"></div>
                    <div class="mini-particle" style="left:80%;animation-delay:3.5s;"></div>
                </div>
                <div class="deco-sparkle-side deco-sparkle-l"></div>
                <div class="deco-sparkle-side deco-sparkle-r"></div>
                <div class="book-item-number">{{ $bookNumPadded }}</div>
                <div class="deco-icon {{ $decoIcon }}"></div>

                <div class="book-promo-section">
                    <div class="book-promo-row">
                        <div class="book-cover-side">
                            <div class="book-cover-wrapper">
                                <div class="book-cover">
                                    <img class="book-img" src="{{ $coverPath }}" alt="{{ $book->title }}">
                                </div>
                            </div>
                        </div>
                        <div class="promo-side">
                            <div class="book-label">Book {{ $bookNum }}</div>
                            <h3 class="promo-title">{{ $book->title }}</h3>
                            <p>{{ $book->author }}</p>
                            <h1 class="promo-subtitle">{{ $book->subtitle }}</h1>
                            <div class="promo-divider"></div>
                            <div class="promo-content-row">
                                <div class="promo-text-col">
                                    <p class="promo-description">{{ $book->short_description }}</p>
                                </div>

                                @if ($isAvailable)
                                    <div class="promo-buttons-col">
                                        <div class="availability">
                                            <span class="availability-dot"></span>
                                            <span class="availability-text">Available Now</span>
                                        </div>
                                        <a href="{{ url('books/' . $book->id) }}" class="btn-outline-gold">Learn
                                            More</a>
                                    </div>
                                @else
                                    <div class="coming-soon-panel">
                                        <div class="coming-soon-content-book">
                                            <div class="coming-soon-text-book">Coming<br>Soon</div>
                                            <div class="coming-soon-line"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="themes-row">
                                @foreach ($themes as $theme)
                                    <span class="theme-tag">{{ $theme }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @empty
            <div class="container text-center py-5">
                <h3 style="color:var(--muted);">No books found in the collection.</h3>
            </div>
        @endforelse

        <!-- PAGINATION SECTION -->
        <div class="pagination-wrapper">
            <nav class="pagination-nav">
                <ul class="pagination">

                    {{-- Previous Page Link --}}
                    @if ($books->onFirstPage())
                        <li class="disabled">
                            <span>&laquo; Prev</span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $books->previousPageUrl() }}">&laquo; Prev</a>
                        </li>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                        @if ($page == $books->currentPage())
                            <li class="active">
                                <span>{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($books->hasMorePages())
                        <li>
                            <a href="{{ $books->nextPageUrl() }}">Next &raquo;</a>
                        </li>
                    @else
                        <li class="disabled">
                            <span>Next &raquo;</span>
                        </li>
                    @endif

                </ul>
            </nav>
        </div>

    </div>

    <!-- FAQ -->
    <section class="book-faq-section">
        <div class="container">
            <div class="book-faq-search-wrap">
                <input type="text" id="bookFaqSearch" placeholder="Search questions...">
                <span class="book-faq-search-icon">⌕</span>
            </div>

            <div class="book-faq-tabs mt-5">
                <button class="book-faq-tab book-active" data-category="all">All Questions</button>
                <button class="book-faq-tab" data-category="books">The Books</button>
                <button class="book-faq-tab" data-category="characters">Characters</button>
                <button class="book-faq-tab" data-category="ordering">Ordering</button>
                <button class="book-faq-tab" data-category="education">Education</button>
            </div>

            <div class="book-faq-list">
                <div class="book-faq-item" data-category="books">
                    <button class="book-faq-question">
                        <span class="book-faq-num">01</span>
                        <span>What age group is the series for?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            The series is designed for children aged 5 to 12. Younger readers enjoy the colourful
                            characters and adventure, while older readers connect with the deeper themes of friendship,
                            courage, and discovery. Parents love reading them aloud too!
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="books">
                    <button class="book-faq-question">
                        <span class="book-faq-num">02</span>
                        <span>Do the books need to be read in order?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            Each book is a standalone adventure, so you can jump in anywhere. However, reading them in
                            order reveals a bigger story about the world beneath the mountain and how the characters
                            grow together. We recommend starting with Book 1 for the full experience.
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="education">
                    <button class="book-faq-question">
                        <span class="book-faq-num">03</span>
                        <span>Are the books educational?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            Absolutely. While the stories are fun adventures first, they weave in real concepts from
                            geology, earth science, history, and environmental awareness. Each book includes a "Did You
                            Know?" section with fascinating facts about the real-world topics explored in the story.
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="characters">
                    <button class="book-faq-question">
                        <span class="book-faq-num">04</span>
                        <span>Who are the main characters?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            The series follows Oriella, a brave little gold particle, along with her friends Emmyora
                            (the wise one), Aurexi (the strategic thinker), and Maddira (the creative inventor). They're
                            guided by Papa Oro Minatore, the kind miner who watches over them all.
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="ordering">
                    <button class="book-faq-question">
                        <span class="book-faq-num">05</span>
                        <span>Where can I buy the books?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            Book 1, "Journey To The River," is available now on <a href="#">Amazon</a>. The
                            remaining books in the series will be available on Amazon and other major retailers as they
                            release. Sign up for our newsletter to be the first to know.
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="books">
                    <button class="book-faq-question">
                        <span class="book-faq-num">06</span>
                        <span>How many books are in the series?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            There are four books planned in the first arc: "Journey To The River," "Hidden Treasures
                            Beneath The Mountain Trails," "Caves Of Fossils," and "The Old Mine Shaft." Each one
                            explores a different part of the underground world.
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="education">
                    <button class="book-faq-question">
                        <span class="book-faq-num">07</span>
                        <span>Are there activities or resources that go with the books?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            Yes! We're developing coloring pages, printable activities, treasure hunts, educational
                            games, and videos that pair with each book. These will be available on our <a
                                href="{{ url('activities') }}">Activities page</a> as they launch.
                        </div>
                    </div>
                </div>
                <div class="book-faq-item" data-category="ordering">
                    <button class="book-faq-question">
                        <span class="book-faq-num">08</span>
                        <span>Can I order in bulk for a school or library?</span>
                        <span class="book-faq-arrow"><svg viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg></span>
                    </button>
                    <div class="book-faq-answer">
                        <div class="book-faq-answer-inner">
                            Of course! We offer special pricing for schools, libraries, and educational programmes.
                            Please reach out through our <a href="{{ url('contact') }}">Contact page</a> and we'll be
                            happy to help set up a bulk order.
                        </div>
                    </div>
                </div>
            </div>

            <div class="book-faq-no-results" id="bookFaqNoResults">
                <div class="book-no-icon">🔍</div>
                <p>No questions found. Try a different search term.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="newsletter-section deco-section">
        <div class="deco-corner deco-tl"></div>
        <div class="deco-corner deco-tr"></div>
        <div class="deco-corner deco-bl"></div>
        <div class="deco-corner deco-br"></div>
        <div class="deco-dot deco-dot-1"></div>
        <div class="deco-dot deco-dot-2"></div>
        <div class="deco-particles-mini deco-particles-left-mini">
            <div class="mini-particle" style="left:5%;animation-delay:0s;"></div>
            <div class="mini-particle" style="left:25%;animation-delay:1.2s;"></div>
            <div class="mini-particle" style="left:50%;animation-delay:2.4s;"></div>
            <div class="mini-particle" style="left:75%;animation-delay:3.6s;"></div>
            <div class="mini-particle" style="left:90%;animation-delay:4.8s;"></div>
        </div>
        <div class="deco-particles-mini deco-particles-right-mini">
            <div class="mini-particle" style="left:10%;animation-delay:0.6s;"></div>
            <div class="mini-particle" style="left:35%;animation-delay:1.8s;"></div>
            <div class="mini-particle" style="left:60%;animation-delay:3s;"></div>
            <div class="mini-particle" style="left:85%;animation-delay:4.2s;"></div>
        </div>
        <div class="deco-sparkle-side deco-sparkle-l"></div>
        <div class="deco-sparkle-side deco-sparkle-r"></div>
        <div class="deco-icon deco-icon-compass-sm"></div>
        <div class="deco-icon deco-icon-pick"></div>
        <div class="deco-icon deco-icon-gem"></div>
        <div class="deco-line-h deco-line-h-top"></div>
        <div class="deco-line-h deco-line-h-bottom"></div>
        <div class="deco-orb-sm deco-orb-sm-1"></div>
        <div class="deco-orb-sm deco-orb-sm-2"></div>
        <div class="deco-mountain-sm deco-mountain-left-sm"></div>
        <div class="deco-mountain-sm deco-mountain-right-sm"></div>
        <div class="deco-monogram-sm">P</div>
        <div class="deco-dotted-v-left"></div>
        <div class="deco-dotted-v-right"></div>
        <div class="deco-lantern-sm deco-lantern-left-sm"></div>
        <div class="deco-lantern-sm deco-lantern-right-sm"></div>
        <div class="deco-star-row">
            <span class="deco-star">✦</span>
            <span class="deco-star">✦</span>
            <span class="deco-star">✦</span>
            <span class="deco-star">✦</span>
            <span class="deco-star">✦</span>
        </div>
        <div class="deco-side-quote-sm">Where gold glows</div>

        <div class="container text-center position-relative" style="z-index:2;">
            <h2 class="section-title">Begin The Adventure Today</h2>
            <p>Discover a world where gold glows, friendships shine, and imagination lights the way.</p>
            <div class="mt-4">
                @if ($books->count() > 0)
                    <a href="{{ url('books/' . $books->first()->id) }}" class="btn btn-gold btn-lg me-2">Start With
                        Book One</a>
                @else
                    <a href="#" class="btn btn-gold btn-lg me-2">Start With Book One</a>
                @endif
                <a href="{{ url('contact') }}" class="btn btn-outline-gold btn-lg">Contact The Author</a>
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
                    <li><a href="{{ url('the-book') }}">Books</a></li>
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
            © {{ date('Y') }} Papa Oro Minatore. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/Book.js') }}"></script>

    <script>
        (function() {
            const searchInput = document.getElementById('live-book-search');
            const dropdown = document.getElementById('search-dropdown');
            const resultsList = document.getElementById('dropdown-results-list');
            const spinner = document.getElementById('search-spinner');
            const noResults = document.getElementById('no-results-msg');
            const resultCount = document.getElementById('result-count');

            let debounceTimer;
            let activeIndex = -1;

            const SEARCH_URL = "{{ route('books.search.ajax') }}";
            const STORAGE_URL = "{{ asset('storage') }}";

            // Get current page from URL
            const urlParams = new URLSearchParams(window.location.search);
            const CURRENT_PAGE = parseInt(urlParams.get('page')) || 1;

            if (!searchInput) {
                console.error('Search input #live-book-search not found!');
                return;
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                const query = this.value.trim();

                if (query.length < 2) {
                    hideDropdown();
                    return;
                }

                spinner.style.display = 'block';

                debounceTimer = setTimeout(() => {
                    fetch(`${SEARCH_URL}?q=${encodeURIComponent(query)}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => {
                            if (!res.ok) throw new Error(`HTTP ${res.status}`);
                            return res.json();
                        })
                        .then(books => {
                            spinner.style.display = 'none';
                            activeIndex = -1;
                            renderResults(books);
                        })
                        .catch(err => {
                            spinner.style.display = 'none';
                            console.error('Search error:', err);
                        });
                }, 250);
            });

            searchInput.addEventListener('keydown', function(e) {
                if (!dropdown.style.display || dropdown.style.display === 'none') return;

                const items = resultsList.querySelectorAll('.search-result-item');

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = Math.min(activeIndex + 1, items.length - 1);
                    updateActive(items);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = Math.max(activeIndex - 1, 0);
                    updateActive(items);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (activeIndex >= 0 && items[activeIndex]) {
                        items[activeIndex].click();
                    }
                } else if (e.key === 'Escape') {
                    hideDropdown();
                    searchInput.blur();
                }
            });

            function updateActive(items) {
                items.forEach((item, i) => {
                    item.classList.toggle('active', i === activeIndex);
                });
                if (items[activeIndex]) {
                    items[activeIndex].scrollIntoView({
                        block: 'nearest'
                    });
                }
            }

            function renderResults(books) {
                if (books.length === 0) {
                    resultsList.innerHTML = '';
                    noResults.style.display = 'flex';
                    resultCount.textContent = '0 found';
                    dropdown.style.display = 'block';
                    return;
                }

                noResults.style.display = 'none';
                resultCount.textContent = `${books.length} found`;

                resultsList.innerHTML = books.map((book, index) => {
                    let coverHtml;
                    if (book.cover_image) {
                        coverHtml =
                            `<img src="${STORAGE_URL}/${book.cover_image}" alt="" loading="lazy" onerror="this.style.display='none'; this.parentElement.innerHTML='<span>${(book.title || '?').charAt(0)}</span>'">`;
                    } else {
                        coverHtml = `<span>${(book.title || '?').charAt(0)}</span>`;
                    }

                    const subtitleHtml = book.subtitle ?
                        `<p class="result-subtitle">${escapeHtml(book.subtitle)}</p>` :
                        '';

                    // Show page indicator if book is on another page
                    const pageBadge = book.page !== CURRENT_PAGE ?
                        `<span class="page-badge">Page ${book.page}</span>` :
                        '';

                    return `
                <div class="search-result-item" data-index="${index}" data-target-id="${book.id}" data-page="${book.page}">
                    <div class="result-cover">${coverHtml}</div>
                    <div class="result-info">
                        <p class="result-title">${escapeHtml(book.title)} ${pageBadge}</p>
                        ${subtitleHtml}
                    </div>
                    <svg class="result-arrow" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            `;
                }).join('');

                resultsList.querySelectorAll('.search-result-item').forEach(item => {
                    item.addEventListener('click', function() {
                        const targetId = this.dataset.targetId;
                        const bookPage = parseInt(this.dataset.page);

                        if (bookPage !== CURRENT_PAGE) {
                            // Redirect to correct page with hash
                            window.location.href =
                                `{{ route('books') }}?page=${bookPage}#book-${targetId}`;
                        } else {
                            // Same page - just scroll
                            scrollToBook(targetId);
                            hideDropdown();
                            searchInput.value = '';
                        }
                    });
                });

                dropdown.style.display = 'block';
            }

            function scrollToBook(id) {
                let target = document.getElementById(`book-${id}`);

                if (!target) {
                    target = document.querySelector(`[data-book-id="${id}"]`);
                }

                if (!target) {
                    console.error('Book not found for ID:', id);
                    return;
                }

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                document.querySelectorAll('.book-card-highlight').forEach(el => {
                    el.classList.remove('book-card-highlight');
                });

                target.classList.add('book-card-highlight');
                setTimeout(() => target.classList.remove('book-card-highlight'), 2000);
            }

            function hideDropdown() {
                dropdown.style.display = 'none';
                activeIndex = -1;
            }

            function escapeHtml(text) {
                if (!text) return '';
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            document.addEventListener('click', function(e) {
                if (!e.target.closest('.book-search-container')) {
                    hideDropdown();
                }
            });

            // ===== AUTO-SCROLL ON PAGE LOAD IF HASH EXISTS =====
            if (window.location.hash) {
                const hashId = window.location.hash.substring(1); // remove #
                setTimeout(() => {
                    const target = document.getElementById(hashId);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        target.classList.add('book-card-highlight');
                        setTimeout(() => target.classList.remove('book-card-highlight'), 2000);
                    }
                }, 300); // small delay to ensure page is fully loaded
            }

            console.log('Book search ready. Current page:', CURRENT_PAGE);
        })();
    </script>
</body>

</html>
