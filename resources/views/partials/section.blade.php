<!-- Mobile search panel (toggle) -->
<div id="mobile-search-panel" class="mobile-search-panel d-none d-md-none">
    <div class="container py-2">
        <div class="d-flex gap-2">
            <input id="mobile-search-input" class="form-control" type="search" placeholder="Rechercher des produits..." />
            <button id="mobile-search-btn" class="btn btn-primary">search</button>
            <button id="mobile-search-close" class="btn btn-light">✕</button>
        </div>
        <div id="mobile-search-results" class="mt-2 list-group"></div>
    </div>
</div>

<!-- Offcanvas mobile menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileOffcanvas" aria-labelledby="mobileOffcanvasLabel">
    <div class="offcanvas-header">
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <h5 class="offcanvas-title" style="font-weight: bold; display: flex">
        Menu
    </h5>
    <div class="offcanvas-body">
        <nav>
            <ul class="list-unstyled">
                <li class="mb-2">
                    <a class="text-decoration-none" href="{{ route('index') }}">HOME</a>
                </li>
                <li class="mb-2">
                    <a class="text-decoration-none" href="{{ route('boutique') }}">SHOP</a>
                </li>
                <li class="mb-2">
                    <a class="text-decoration-none" href="{{ route('contact') }}">CONTACT</a>
                </li>
            </ul>
        </nav>
    </div>
</div>
<!-- End Offcanvas mobile menu -->
