<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a href="index.html" class="navbar-brand">
            <h1 class="text-primary display-6" style="font-size: 1.9rem;margin-left: 9px;">Test</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
            aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto">
                <a href="index.html" class="nav-item nav-link active">Home</a>
                <a href="/shop" class="nav-item nav-link">Shop</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Tentang
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bg-white" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="cart.html">Mitra 1</a></li>
                        <li><a class="dropdown-item" href="checkout.html">Mitra 2</a></li>
                        <li><a class="dropdown-item" href="testimonial.html">Mitra 3</a></li>
                        <li><a class="dropdown-item" href="404.html">Mitra 4</a></li>
                        <li><a class="dropdown-item" href="404.html">Mitra 5</a></li>
                    </ul>
                </div>
            </div>
            <form class="d-flex me-3">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" id="dropdownUser" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fas fa-user fa-2x"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end bg-white" aria-labelledby="dropdownUser">
                    <!-- Pastikan untuk menyesuaikan logika autentikasi di sini jika diperlukan -->
                    @if(Auth::check())
                    <a class="dropdown-item" href="#">
                        {{ Auth::user()->name }}
                    </a>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    @else
                    <a class="dropdown-item" href="{{ route('login') }}">
                        Login
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</nav>
