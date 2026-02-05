<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Confirmation de commande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .confirmation-card {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .confirmation-icon {
            font-size: 60px;
            color: #28a745;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="confirmation-card">
            <div class="confirmation-icon">✔</div>
            <h2 class="mt-3">Merci pour votre commande 🎉</h2>
            <p class="text-muted">Votre commande a été enregistrée avec succès.</p>

            <div class="mt-4">
                <h5>Numéro de commande :</h5>
                <p id="order-id" class="fw-bold text-primary"></p>

                <h5>Résumé :</h5>
                <p>Total : <span id="order-total"></span></p>
                <p>Méthode de paiement : <span id="order-payment"></span></p>
                <p>Livraison prévue sous 2 à 5 jours ouvrables 🚚</p>
            </div>

            <div class="mt-4">
                <a href="index.html" class="btn btn-primary">Retour à l’accueil</a>
                <a href="Mes-Reservation.html" class="btn btn-outline-secondary">Suivre ma commande</a>
            </div>
        </div>
    </div>

    <script>
        // Récupère les infos stockées après checkout
        const orderData = JSON.parse(localStorage.getItem("lastOrder") || "{}");

        if (orderData.id) {
            document.getElementById("order-id").textContent = "#" + orderData.id;
            document.getElementById("order-total").textContent =
                orderData.total + " FCFA";
            document.getElementById("order-payment").textContent =
                orderData.payment;
        } else {
            document.getElementById("order-id").textContent = "Non disponible";
        }

        // Vider le panier après confirmation
        localStorage.removeItem("cart");
    </script>

