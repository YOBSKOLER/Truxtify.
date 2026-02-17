


<header class="sticky-top">
    <div class="d-flex align-items-center header-left">
        <!-- Hamburger left (mobile) -->
        <button class="btn btn-link text-white mobile-hamburger d-md-none me-2 p-1" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#mobileOffcanvas" aria-controls="mobileOffcanvas">
            <i class="bi bi-list fs-3"></i>
        </button>

        <div class="logo">
            <a href="header.html"><strong><span>TRU<span class="custom-x"></span>TIFY</span></strong></a>
        </div>
    </div>

    <div id="desktop-search-panel">
        <form class="search-bar d-flex me-3">
            <input id="desktop-search-input" class="form-control d-none d-md-block desktop-search-toggle" type="search"
                placeholder="search for products" /><button id="desktop-search-btn" class="btn "><i
                    class="bi bi-search fs-7"></i></button>

        </form>
        <div id="desktop-search-results" class="mt-2 list-group"></div>
    </div>


    <div class="navbar navbar-expand-ig">
        <ul class="navbar me-auto mb-2 mb-ig-0">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('index') }}">HOME</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('boutique') }}">SHOP</a>
            </li>
            <li class="nav-item"><a class="nav-link" href="">CONTACT</a></li>
        </ul>
    </div>

    <div class="d-flex align-items-center gap-2 ms-2">
        <button class="btn btn-link text-white d-md-none mobile-search-toggle p-1 me-1" type="button"
            aria-label="Rechercher">
            <i class="bi bi-search fs-4"></i>
        </button>
        <!-- Cart icon (icon-only) -->
        <a href="{{ route('cart') }}" class="cart-icon text-white position-relative me-1">
            <i class="bi bi-cart-fill fs-4"></i>
            <span id="cart-count"
                class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
        </a>

        @auth
            <div class="dropdown ms-2">
                <button class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown">
                    {{ Auth::user()->name }}
                </button>

                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Mon profil</a></li>
                    <li><a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Déconnexion
                        </a></li>
                </ul>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
                    @csrf
                </form>
            </div>
        @else
            <button class="btn btn-outline-light ms-2" onclick="openPopup()">
                LOGIN
            </button>
        @endauth
    </div>
</header>
