<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Papa Oro Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>

<body>

    <!-- Mobile Toggle -->
    <button class="mobile-toggle" id="mobileToggle" onclick="openSidebar()">
        <i data-feather="menu"></i>
    </button>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ============ SIDEBAR ============ -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h4>Papa Oro Minatore</h4>
            <p>The Little Gold Particles</p>
        </div>

        <nav class="sidebar-nav">
            <ul class="list-unstyled mb-0">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard-index') }}"
                        class="nav-link {{ request()->routeIs('dashboard-index') ? 'active' : '' }}">
                        <i data-feather="home"></i>
                        Dashboard
                    </a>
                </li>

                <div class="nav-section">
                    <div class="nav-section-title">Content</div>
                </div>

                <!-- Books Manager -->
                <li class="nav-item">
                    <a href="#booksSubmenu"
                        class="nav-link {{ request()->routeIs('dashboard-books*') ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->routeIs('dashboard-books*') ? 'true' : 'false' }}"
                        aria-controls="booksSubmenu">
                        <i data-feather="book"></i>
                        <span>Books Manager</span>
                        <span class="nav-arrow">▶</span>
                    </a>
                    <ul class="sub-menu collapse list-unstyled {{ request()->routeIs('dashboard-books*') ? 'show' : '' }}"
                        id="booksSubmenu">
                        <li>
                            <a href="{{ route('admin.books.index') }}"
                                class="nav-link {{ request()->routeIs('dashboard-books') && !request()->has('add') ? 'active' : '' }}">
                                All Books
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Characters Manager -->
                <li class="nav-item">
                    <a href="#charactersSubmenu"
                        class="nav-link {{ request()->routeIs('admin.characters.*') ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->routeIs('admin.characters.*') ? 'true' : 'false' }}"
                        aria-controls="charactersSubmenu">
                        <i data-feather="users"></i>
                        <span>Characters Manager</span>
                        <span class="nav-arrow">▶</span>
                    </a>
                    <ul class="sub-menu collapse list-unstyled {{ request()->routeIs('admin.characters.*') ? 'show' : '' }}"
                        id="charactersSubmenu">
                        <li>
                            <a href="{{ route('admin.characters.index') }}"
                                class="nav-link {{ request()->routeIs('admin.characters.index') ? 'active' : '' }}">
                                All Characters
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Activities Manager -->
                <li class="nav-item">
                    <a href="#activitiesSubmenu"
                        class="nav-link {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->routeIs('admin.activities.*') ? 'true' : 'false' }}"
                        aria-controls="activitiesSubmenu">
                        <i data-feather="activity"></i>
                        <span>Activities Manager</span>
                        <span class="nav-arrow">▶</span>
                    </a>
                    <ul class="sub-menu collapse list-unstyled {{ request()->routeIs('admin.activities.*') ? 'show' : '' }}"
                        id="activitiesSubmenu">
                        <li>
                            <a href="{{ route('admin.activities.index') }}"
                                class="nav-link {{ request()->routeIs('admin.activities.index') ? 'active' : '' }}">
                                All Categories
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Digital Products -->
                <li class="nav-item">
                    <a href="#productsSubmenu"
                        class="nav-link {{ request()->routeIs('admin.digital-products.*') ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->routeIs('admin.digital-products.*') ? 'true' : 'false' }}"
                        aria-controls="productsSubmenu">
                        <i data-feather="package"></i>
                        <span>Digital Products</span>
                        <span class="nav-arrow">▶</span>
                    </a>
                    <ul class="sub-menu collapse list-unstyled {{ request()->routeIs('admin.digital-products.*') ? 'show' : '' }}"
                        id="productsSubmenu">
                        <li>
                            <a href="{{ route('admin.digital-products.index') }}"
                                class="nav-link {{ request()->routeIs('admin.digital-products.index') ? 'active' : '' }}">
                                All Products
                            </a>
                        </li>
                    </ul>
                </li>

                <div class="nav-section">
                    <div class="nav-section-title">Sales</div>
                </div>

                <!-- Orders / Downloads -->
                <li class="nav-item">
                    <a href="#ordersSubmenu"
                        class="nav-link {{ request()->routeIs('dashboard-orders*') ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->routeIs('dashboard-orders*') ? 'true' : 'false' }}"
                        aria-controls="ordersSubmenu">
                        <i data-feather="shopping-bag"></i>
                        Orders / Downloads
                        <span class="nav-arrow">▶</span>
                    </a>
                    <ul class="sub-menu collapse list-unstyled {{ request()->routeIs('dashboard-orders*') ? 'show' : '' }}"
                        id="ordersSubmenu">
                        <li>
                            <a href="{{ route('dashboard-orders') }}"
                                class="nav-link {{ request()->routeIs('dashboard-orders') && !request()->has('abandoned') ? 'active' : '' }}">All
                                Orders</a>
                        </li>
                    </ul>
                </li>

                <!-- Promo Codes -->

                <li class="nav-item">
                    <a href="{{ route('admin.promo-codes.index') }}"
                        class="nav-link {{ request()->routeIs('admin.promo-codes.*') ? 'active' : '' }}">
                        <i data-feather="percent"></i>
                        <span>Promo Codes</span>
                    </a>
                </li>

                <div class="nav-section">
                    <div class="nav-section-title">Communication</div>
                </div>

                <!-- Newsletter -->
                <li class="nav-item">
                    <a href="{{ route('admin.newsletter.index') }}"
                        class="nav-link {{ request()->routeIs('admin.newsletter.*') ? 'active' : '' }}">
                        <i data-feather="mail"></i>
                        <span>Newsletter</span>
                    </a>
                </li>

                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                </div>

                <!-- View Website -->
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link" target="_blank">
                        <i data-feather="external-link"></i>
                        View Website
                    </a>
                </li>

            </ul>
        </nav>

        <!-- User Profile -->
        <div class="sidebar-user">
            @php
                $user = auth()->user();
                $initials = collect(explode(' ', $user->name))
                    ->map(fn($n) => strtoupper($n[0]))
                    ->take(2)
                    ->implode('');
            @endphp
            <div class="user-avatar">{{ $initials }}</div>
            <div class="user-info">
                <div class="user-name">{{ $user->name }}</div>
                <div class="user-role">{{ ucfirst($user->role) }}</div>
            </div>
        </div>
    </aside>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="main-content">

        <!-- Top Header Bar -->
        <div class="top-header">
            <div class="top-header-left">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard-index') }}">Dashboard</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
            <div class="top-header-right">
                @section('top-header-right')
                    <div class="header-avatar">{{ $initials }}</div>
                @show
            </div>
        </div>

        @hasSection('page-header')
            @yield('page-header')
        @endif

        <!-- Page Content -->
        <div class="page-content">
            @yield('content')
        </div>

    </main>

    @yield('panels')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        feather.replace();

        function openSidebar() {
            document.querySelector('.sidebar').classList.add('show');
            document.getElementById('sidebarOverlay').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            document.querySelector('.sidebar').classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
