@section('title', 'Accueil || Truxtify')
<x-app-layout>
    <div class="hero">
        <div id="heroCarousel" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true"
                    aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner h-100">
                <div class="carousel-item active h-100">
                    <video src="/photos/TRUXTIFY.mp4" autoplay loop muted class="hero-carousel-media"></video>
                    <div class="carousel-caption d-none d-md-block">
                        <h1>Welcome to Truxtify</h1>
                        <p>Discover our best offer and exclusive promotion !</p>
                        <a href="boutique.html" class="btn btn-dark btn-lg">SHOP NOW</a>
                    </div>
                </div>
                <div class="carousel-item h-100">
                    <img src="photos/hero1.png" class="hero-img" alt="Flyer Truxtify" />
                    <div class="carousel-caption d-none d-md-block">
                        <h1></h1>
                        <p></p>
                    </div>
                </div>
                <div class="carousel-item h-100">
                    <img src="photos/hero2.png" class="hero-img" alt="Flyer Truxtify" />
                    <div class="carousel-caption d-none d-md-block">
                        <h1></h1>
                        <p></p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"
                title="Précédent">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"
                title="Suivant">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
    <!--categories -->
    <section class="py-4">
        <div class="container">
            <div class="categories-header mb-3">
                <h2 class="mb-0 text-start">
                    <strong>Featured Categories</strong>
                </h2>
                <!-- Contrôles Swiper -->
                <div class="swiper-button">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
            <div class="swiper categories-swiper">
                <div class="swiper-wrapper text-center">
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/t-shirt.png" class="mx-auto"
                                    alt="Clothing" /></a>
                            <h5 class="mt-2">Mode</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/smartphone--v1.png"
                                    class="mx-auto" alt="Electronics" /></a>
                            <h5 class="mt-2">Electronics</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/lamp.png" class="mx-auto"
                                    alt="Home & Living" /></a>
                            <h5 class="mt-2">Home & Living</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/necklace.png" class="mx-auto"
                                    alt="Jewelry" /></a>
                            <h5 class="mt-2">Jewelry</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/laptop--v1.png" class="mx-auto"
                                    alt="Computers" /></a>
                            <h5 class="mt-2">Computers</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/shampoo.png" class="mx-auto"
                                    alt="Skin-care" /></a>
                            <h5 class="mt-2">Beauty / Self-care</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/trainers.png" class="mx-auto"
                                    alt="Shoes" /></a>
                            <h5 class="mt-2">Shoes/fitness</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/teddy-bear.png"
                                    class="mx-auto" alt="Kids" /></a>
                            <h5 class="mt-2">Kids / Toys</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/color/96/apple-watch-apps.png"
                                    class="mx-auto" alt="Connected-Watch" /></a>
                            <h5 class="mt-2">Connected Watch</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card category-card p-3 shadow-sm">
                            <a href=""><img src="https://img.icons8.com/emoji/96/handbag.png" class="mx-auto"
                                    alt="hand-bag" /></a>
                            <h5 class="mt-2">hand-bag</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Produits phares -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Produits phares</h2>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="1" data-name="Montre Élégante" data-price="15000"
                            data-image="photos/OIP.png">♡</span>
                        <a href="product.html"><img src="photos/OIP.png" class="card-img-top" alt="Produit 1" />
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Montre Elegante</h5>
                            <p class="text-muted">15.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="1" data-name="Montre Elegante"
                                data-price="10000" data-image="OIP.png">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="5" data-name="New Balance" data-price="15000"
                            data-image="photos/IMG-20250818-WA0005.jpg">♡</span>
                        <a href="product.html"><img src="photos/IMG-20250818-WA0005.jpeg" class="card-img-top"
                                alt="Produit 5" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">New Balance</h5>
                            <p class="text-muted">15.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="5" data-name="New Balance"
                                data-price="15000" data-image="IMG-20250818-WA0005.jpg">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="6" data-name="Pair Homme" data-price="30000"
                            data-image="photos/IMG-20250818-WA0008.jpg">♡</span>
                        <a href="product.html"><img src="photos/IMG-20250818-WA0008.jpg" class="card-img-top"
                                alt="Produit 3" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Pair Homme</h5>
                            <p class="text-muted">30.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="6" data-name="Pair Homme"
                                data-price="30000" data-image="IMG-20250818-WA0008.jpg">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="3" data-name="Jordan 4" data-price="30000"
                            data-image="photos/jordan4.jpeg">♡</span>
                        <a href="product.html"><img src="photos/jordan4.jpeg" class="card-img-top"
                                alt="Produit 4" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Jordan 4</h5>
                            <p class="text-muted">10.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="3" data-name="Jordan 4"
                                data-price="30000" data-image="jordan4.jpeg">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Ajout : 10 nouveaux produits -->
                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="20" data-name="Casquette Street" data-price="5000"
                            data-image="photos/casquette.webp">♡</span>
                        <a href="product.html"><img src="photos/casquette.webp" class="card-img-top"
                                alt="Casquette Street" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Casquette Street</h5>
                            <p class="text-muted">5.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="20" data-name="Casquette Street"
                                data-price="5000" data-image="Casquette.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="21" data-name="T-shirt Oversize" data-price="7000"
                            data-image="photos/t-shirt.jpeg">♡</span>
                        <a href="product.html"><img src="photos/t-shirt.jpeg" class="card-img-top"
                                alt="T-shirt Basique" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">T-shirt Oversize</h5>
                            <p class="text-muted">7.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="21" data-name="T-shirt Basique"
                                data-price="7000" data-image="tshirt21.jpg">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="22" data-name="jersey" data-price="15000"
                            data-image="photos/jersey.jpeg">♡</span>
                        <a href="product.html"><img src="photos/jersey.jpeg" class="card-img-top"
                                alt="Short Sport" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Jersey</h5>
                            <p class="text-muted">15.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="22" data-name="Short Sport"
                                data-price="15000" data-image="jersey.jpeg">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="23" data-name="Timber-Land" data-price="30000"
                            data-image="photos/Timber land.jpeg">♡</span>
                        <a href="product.html"><img src="photos/Timber land.jpeg" class="card-img-top"
                                alt="Sweat Zippé" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Timber-Land</h5>
                            <p class="text-muted">30.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="23" data-name="Timber-Land"
                                data-price="30000" data-image="Timber land.jpeg">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="24" data-name="Iphone 13" data-price="200000"
                            data-image="photos/iphone.webp">♡</span>
                        <a href="product.html"><img src="photos/iphone.webp" class="card-img-top"
                                alt="Iphone 13" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Iphone 13</h5>
                            <p class="text-muted">200.000</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="24" data-name="Sandales Plage"
                                data-price="200000" data-image="iphone.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="25" data-name="Ceinture Cuir" data-price="8000"
                            data-image="photos/ceinture.webp">♡</span>
                        <a href="product.html"><img src="photos/ceinture.webp" class="card-img-top"
                                alt="Ceinture Cuir" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Ceinture Cuir</h5>
                            <p class="text-muted">8.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="25" data-name="Ceinture Cuir"
                                data-price="8000" data-image="ceinture.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="26" data-name="Play Station Ps5" data-price="3000"
                            data-image="photos/ps5.webp">♡</span>
                        <a href="product.html"><img src="photos/ps5.webp" class="card-img-top"
                                alt="Play Station Ps5" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Play Station Ps5</h5>
                            <p class="text-muted">600 000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="26" data-name="Play Station Ps5"
                                data-price="600000" data-image="ps5.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="27" data-name="Baskets Mode" data-price="8000"
                            data-image="photos/Basket.webp">♡</span>
                        <a href="product.html"><img src="photos/Basket.webp" class="card-img-top"
                                alt="Baskets Mode" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Baskets Mode</h5>
                            <p class="text-muted">8.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="27" data-name="Baskets Mode"
                                data-price="8000" data-image="Basket.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="28" data-name="Quater zip" data-price="8000"
                            data-image="photos/Quater.webp">♡</span>
                        <a href="product.html"><img src="photos/Quater.webp" class="card-img-top"
                                alt="Quater Zip" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Quater Zip</h5>
                            <p class="text-muted">8.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="28" data-name="Quater Zip"
                                data-price="8000" data-image="Quater.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card product-card shadow-sm">
                        <span class="wishlist-icon" data-id="29" data-name="Montre Classique" data-price="32000"
                            data-image="photos/montre29.webp">♡</span>
                        <a href="product.html"><img src="photos/montre29.webp" class="card-img-top"
                                alt="Montre Classique" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title">Montre Classique</h5>
                            <p class="text-muted">32.000 FCFA</p>
                            <a href="product.html" class="btn btn-sm btn-details">Voir détails</a>
                            <button class="btn btn-add-to-cart" data-id="29" data-name="Montre Classique"
                                data-price="32000" data-image="montre29.webp">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Newsletter -->
    <section class="py-5 text-center">
        <div class="container">
            <h3>Inscrivez-vous à notre newsletter</h3>
            <p>Recevez nos meilleures offres directement dans votre boîte mail</p>
            <form class="d-flex justify-content-center">
                <input type="email" class="form-control w-50 me-2" placeholder="Votre email" />
                <button class="btn btn-dark">S'inscrire</button>
            </form>
        </div>
    </section>
    @include('partials.popup')


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS pour le carousel responsive -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".categories-swiper", {
            slidesPerView: 5,
            spaceBetween: 20,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                0: {
                    slidesPerView: 2,
                },
                768: {
                    slidesPerView: 3,
                },
                992: {
                    slidesPerView: 5,
                },
            },
        });
    </script>
    <script>
        const categoriesSwiper = new Swiper(".categories-swiper", {
            slidesPerView: 4,
            spaceBetween: 20,
            loop: true,

            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },

            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },

            breakpoints: {
                320: {
                    slidesPerView: 2,
                },
                768: {
                    slidesPerView: 3,
                },
                1024: {
                    slidesPerView: 4,
                },
            },
        });
    </script>

    @push('scripts')
        @vite('resources/js/cart.js', 'resources/js/wishlist.js', 'resources/js/popup.js', 'resources/js/header.js')
    @endpush
</x-app-layout>
