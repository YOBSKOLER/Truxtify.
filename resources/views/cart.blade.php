@section('title', 'Cart || Truxtify')
<x-app-layout>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        h1 {
            background-color: white;
            color: #004080;
            padding: 15px 0;
        }

        h1 {
            margin: 0;
            text-align: center;
            font-size: 1.8rem;
        }

        .cart-container {
            margin: 30px auto;
            max-width: 1000px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .cart-item img {
            width: 90px;
            border-radius: 10px;
        }

        .cart-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }

        .cart-summary {
            border-left: 2px solid #ddd;
            padding-left: 20px;
        }

        .btn-checkout {
            background-color: #004080;
            color: white;
            width: 100%;
        }

        .btn-checkout:hover {
            background-color: #003060;
            color: white;
        }

        .btn-remove {
            color: red;
            cursor: pointer;
            font-size: 0.9rem;
        }
    </style>
    <h1><strong>Mon Panier</strong></h1>

    <!-- Panier -->
    <div class="cart-container row">
        <div class="col-md-8" id="cart-items"></div>

        <!-- Résumé panier -->
        <div class="col-md-4 cart-summary">
            <h4>Résumé</h4>
            <p>Sous-total : <span class="float-end" id="subtotal">0 FCFA</span></p>
            <p>Livraison : <span class="float-end">3.000 FCFA</span></p>
            <hr />
            <h5>Total : <span class="float-end" id="cart-total">0 FCFA</span></h5>
            <a href="{{ route('checkout') }}"><button class="btn btn-checkout mt-3" id="checkout">
                    Passer à la caisse
                </button></a>
        </div>
    </div>
    @include('partials.popup')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @push('scripts')
        @vite('resources/js/cart.js', 'resources/js/header.js')
    @endpush
</x-app-layout>
