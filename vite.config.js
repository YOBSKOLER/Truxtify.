import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/cart.css",
                "resources/css/boutique.css",
                "resources/css/head.css",
                "resources/css/index.css",
                "resources/js/app.js",
                "resources/js/checkout.js",
                "resources/js/wishlist.js",
                "resources/js/cart.js",
                "resources/js/popup.js",
                "resources/js/stokage-bd.js",
                "resources/js/header.js",
                "resources/js/dash.js",
            ],
            refresh: true,
        }),
    ],
});
