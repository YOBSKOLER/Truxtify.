@section('title', 'Boutique || Truxtify')
@vite(['resources/css/boutique.css ', 'resources/css/head.css'])
<x-app-layout>
    <!-- FILTRES HORIZONTAUX -->
    <div class="container my-4">
        <div class="filter-bar d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <div>
                <select class="form-select">
                    <option selected>Catégorie</option>
                    <option value="vetements">Vêtements</option>
                    <option value="bijoux">Bijoux</option>
                    <option value="chaussures">Chaussures</option>
                    <option value="accessoires">Accessoires</option>
                </select>
            </div>
            <div>
                <select class="form-select">
                    <option selected>Prix</option>
                    <option value="0-50">0 - 50€</option>
                    <option value="50-100">50 - 100€</option>
                    <option value="100-200">100 - 200€</option>
                </select>
            </div>
            <div>
                <select class="form-select">
                    <option selected>Couleur</option>
                    <option value="noir">Noir</option>
                    <option value="blanc">Blanc</option>
                    <option value="bleu">Bleu</option>
                    <option value="rouge">Rouge</option>
                </select>
            </div>
            <div>
                <select class="form-select">
                    <option selected>Trier par</option>
                    <option value="populaire">Populaire</option>
                    <option value="nouveaux">Nouveautés</option>
                    <option value="prix-asc">Prix croissant</option>
                    <option value="prix-desc">Prix décroissant</option>
                </select>
            </div>
        </div>
    </div>

    <!-- PRODUITS -->
    <div class="container my-5">
        <div class="row g-4">
            <!-- Exemple Produit -->
            <div class="col-md-3 col-6">
                <div class="card product-card">
                    <span class="wishlist-icon" data-id="1" data-name="Montre Élégante" data-price="15000"
                        data-image="photos/OIP.webp">♡</span>
                    <a href="{{ route('product') }}">
                        <img src="photos/OIP.png" class="card-img-top" alt="Montre Élégante" />
                    </a>
                    <div class="card-body text-center">
                        <h6 class="card-title">Montre Élégante</h6>
                        <p class="price">15 000 FCFA</p>
                        <a href="{{ route('product') }}" class="btn btn-sm btn-details">Voir détails</a>
                        <button class="btn btn-add-to-cart" data-id="1" data-name="Montre Élégante"
                            data-price="15000" data-image="OIP.webp">
                            Ajouter au panier
                        </button>
                    </div>
                </div>
            </div>

            <!-- Produit 2 -->
            <div class="col-md-3 col-6">
                <div class="card product-card">
                    <span class="wishlist-icon" data-id="2" data-name="sac à main LOUIS VUITTON" data-price="10000"
                        data-image="photos/sac-lv.webp">♡</span>
                    <a href="product.html"><img src="photos/sac-lv.webp" class="card-img-top" alt="Sac à Main" /></a>
                    <div class="card-body text-center">
                        <h6 class="card-title">Sac à Main LOUIS VUITTON</h6>
                        <p class="price">10 000 FCFA</p>
                        <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                        <button class="btn btn-add-to-cart" data-id="2" data-name="sac à main LOUIS VUITTON"
                            data-price="10000" data-image="sac-lv.webp">
                            Ajouter au panier
                        </button>
                    </div>
                </div>
            </div>

            <!-- Produit 3 -->
            <div class="col-md-3 col-6">
                <div class="card product-card">
                    <span class="wishlist-icon" data-id="3" data-name="Jordan 4" data-price="10000"
                        data-image="photos/jordan4.jpeg">♡</span>
                    <a href="product.html"><img src="photos/jordan4.jpeg" class="card-img-top" alt="Jordan 4" /></a>
                    <div class="card-body text-center">
                        <h6 class="card-title">Jordan 4</h6>
                        <p class="price">10 000 FCFA</p>
                        <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                        <button class="btn btn-add-to-cart" data-id="3" data-name="Jordan 4" data-price="10000"
                            data-image="jordan4.jpeg">
                            Ajouter au panier
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card product-card">
                    <span class="wishlist-icon" data-id="4" data-name="collier-helios-dore" data-price="5000"
                        data-image="photos/collier-helios-dore.avif">♡</span>
                    <a href="product.html"><img src="photos/collier-helios-dore.avif" class="card-img-top"
                            alt="collier-helios-dore" /></a>
                    <div class="card-body text-center">
                        <h6 class="card-title">collier-helios-dore</h6>
                        <p class="price">5 000 FCFA</p>
                        <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                        <button class="btn btn-add-to-cart" data-id="4" data-name="collier-helios-dore"
                            data-price="5000" data-image="collier-helios-dore.avif">
                            Ajouter au panier
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.popup')

    <!-- Dans TOUTES les pages -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @push('scripts')
        @vite('resources/js/cart.js', 'resources/js/wishlist.js', 'resources/js/popup.js', 'resources/js/header.js')
    @endpush


</x-app-layout>
