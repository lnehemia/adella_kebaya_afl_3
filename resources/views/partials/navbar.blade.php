<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        {{-- === LOGO === --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 55px; width: auto;">
        </a>

        {{-- Mobile Cart + Toggler --}}
        <div class="d-lg-none d-flex align-items-center gap-2">
            @auth
                @if(auth()->user()->role === 'user')
                    <a href="{{ url('/cart') }}" class="btn btn-outline-secondary position-relative p-2">
                        <i class="bi bi-cart3 fs-5"></i>
                        @if(count(session('cart', [])) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ count(session('cart', [])) }}
                            </span>
                        @endif
                    </a>
                @endif
            @endauth

            {{-- Toggler untuk membuka menu --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        {{-- Menu Navbar --}}
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav mx-auto text-center" style="gap: 1rem;">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('admin.products.index') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/katalog') }}">Katalog</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/kategori') }}">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/pesanan') }}">Transaksi</a></li>
                    @endif
                @endauth

                @guest
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/katalog') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/kategori') }}">Kategori</a></li>
                @endguest

                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ url('/about') }}">Tentang Kami</a></li>
            </ul>

            {{-- === Bagian kanan desktop === --}}
            <div class="d-none d-lg-flex align-items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'user')
                        <a href="{{ url('/cart') }}" class="btn btn-outline-secondary position-relative p-2">
                            <i class="bi bi-cart3 fs-5"></i>
                            @if(count(session('cart', [])) > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ count(session('cart', [])) }}
                                </span>
                            @endif
                        </a>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @endguest
            </div>

            {{-- === Profil + login mobile === --}}
            <div class="d-lg-none mt-3 text-center">
                @auth
                    <div class="dropdown mb-2">
                        <button class="btn btn-outline-secondary dropdown-toggle w-75" type="button" id="userDropdownMobile"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu w-75 mx-auto mt-2 text-center" aria-labelledby="userDropdownMobile">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth

                @guest
                    <div class="d-flex flex-column align-items-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary w-75">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary w-75">Register</a>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>