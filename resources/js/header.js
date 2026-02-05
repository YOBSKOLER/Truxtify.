// Mobile search toggle + search across index + boutique
document.addEventListener("DOMContentLoaded", () => {
    // Mobile search elements
    const mobileToggle = document.querySelector(".mobile-search-toggle");
    const mobilePanel = document.getElementById("mobile-search-panel");
    const mobileInput = document.getElementById("mobile-search-input");
    const mobileBtn = document.getElementById("mobile-search-btn");
    const mobileResultsEl = document.getElementById("mobile-search-results");
    const mobileCloseBtn = document.getElementById("mobile-search-close");

    // Desktop search elements
    const desktopPanel = document.getElementById("desktop-search-panel");
    const desktopInput = document.getElementById("desktop-search-input");
    const desktopBtn = document.getElementById("desktop-search-btn");
    const desktopResultsEl = document.getElementById("desktop-search-results");

    // debounce helper
    function debounce(fn, wait) {
        let t;
        return function (...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), wait);
        };
    }

    function renderResults(results, resultsContainer) {
        if (!resultsContainer) return;
        resultsContainer.innerHTML = "";
        // if (!results.length) {
        //     resultsContainer.innerHTML =
        //         '<div class="text-white">Aucun résultat</div>';
        //     return;
        // }
        results.forEach((r) => {
            const item = document.createElement("a");
            item.className = "list-group-item list-group-item-action";
            item.href = r.href || "#";
            item.innerHTML = `<div class=\"d-flex align-items-center\">${
                r.image
                    ? `<img src=\"${r.image}\" style=\"width:48px;height:48px;object-fit:cover;margin-right:8px\">`
                    : ""
            }<div><strong>${r.title}</strong><div style=\"font-size:0.85rem;opacity:0.9\">${
                r.price ? r.price : ""
            }</div></div></div>`;
            resultsContainer.appendChild(item);
        });
    }

    async function performSearch(query, resultsContainer) {
        query = (query || "").trim().toLowerCase();
        if (!query) return renderResults([], resultsContainer);
        const results = [];

        // Search current page
        document.querySelectorAll(".card-title").forEach((el) => {
            const title = el.textContent.trim();
            if (title.toLowerCase().includes(query)) {
                const card =
                    el.closest(".card") ||
                    el.closest(".product-card") ||
                    el.parentElement;
                const hrefEl = card ? card.querySelector("a") : null;
                const imgEl = card ? card.querySelector("img") : null;
                const priceEl = card ? card.querySelector(".price") : null;
                results.push({
                    title,
                    href: hrefEl ? hrefEl.getAttribute("href") : "#",
                    image: imgEl ? imgEl.getAttribute("src") : null,
                    price: priceEl ? priceEl.textContent.trim() : null,
                    source: "current",
                });
            }
        });

        renderResults(results, resultsContainer);
    }

    // ===== MOBILE SEARCH =====
    if (mobileToggle && mobilePanel) {
        const openPanel = () => {
            const header = document.querySelector("header");
            const headerH = header ? header.getBoundingClientRect().height : 0;
            mobilePanel.style.top = headerH + "px";
            mobilePanel.style.maxHeight = `calc(100vh - ${headerH}px)`;
            mobilePanel.classList.add("show");
            requestAnimationFrame(() => mobilePanel.classList.add("visible"));
            mobileInput && mobileInput.focus();
            document.addEventListener("click", mobileOutsideListener);
            window.addEventListener("keydown", mobileEscListener);
        };

        const closePanel = () => {
            mobilePanel.classList.remove("visible");
            const onEnd = () => {
                mobilePanel.classList.remove("show");
                mobilePanel.style.top = "";
                mobilePanel.style.maxHeight = "";
                mobilePanel.removeEventListener("transitionend", onEnd);
            };
            mobilePanel.addEventListener("transitionend", onEnd);
            document.removeEventListener("click", mobileOutsideListener);
            window.removeEventListener("keydown", mobileEscListener);
        };

        const mobileOutsideListener = (e) => {
            if (
                !mobilePanel.contains(e.target) &&
                !mobileToggle.contains(e.target)
            ) {
                closePanel();
            }
        };

        const mobileEscListener = (e) => {
            if (e.key === "Escape") closePanel();
        };

        mobileToggle.addEventListener("click", () => {
            if (mobilePanel.classList.contains("show")) closePanel();
            else openPanel();
        });
    }

    if (mobileCloseBtn && mobilePanel) {
        mobileCloseBtn.addEventListener("click", () => {
            mobilePanel.classList.remove("show");
            mobilePanel.style.top = "";
            mobilePanel.style.maxHeight = "";
        });
    }

    // Mobile search interactions
    if (mobileBtn && mobileInput && mobileResultsEl) {
        mobileBtn.addEventListener("click", () =>
            performSearch(mobileInput.value, mobileResultsEl),
        );
        mobileInput.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                performSearch(mobileInput.value, mobileResultsEl);
            }
        });
        mobileInput.addEventListener(
            "input",
            debounce(
                (e) => performSearch(e.target.value, mobileResultsEl),
                300,
            ),
        );
    }

    // ===== DESKTOP SEARCH =====
    if (desktopBtn && desktopInput && desktopResultsEl) {
        desktopBtn.addEventListener("click", () =>
            performSearch(desktopInput.value, desktopResultsEl),
        );
        desktopInput.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                performSearch(desktopInput.value, desktopResultsEl);
            }
        });
        desktopInput.addEventListener(
            "input",
            debounce(
                (e) => performSearch(e.target.value, desktopResultsEl),
                300,
            ),
        );
    }
});

// document.addEventListener("DOMContentLoaded", () => {
//   const userMenu = document.getElementById("user-menu");

//   // Vérifier si un utilisateur est connecté
//   const user = window.user;

//   if (user) {
//     // Menu utilisateur (si connecté)
//     userMenu.innerHTML = `
//       <div class="dropdown">
//         <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
//           👤 ${user.name}
//         </button>
//         <ul class="dropdown-menu dropdown-menu-end">
//           <li><a class="dropdown-item" href="/profile">Mon Profil</a></li>
//           <li><a class="dropdown-item" href="/dashboard">Tableau de Bord</a></li>
//           <li><hr class="dropdown-divider"></li>
//           <li><a class="dropdown-item" href="#" id="logout-btn">Déconnexion</a></li>
//         </ul>
//       </div>
//     `;

//     // Gestion de la déconnexion
//     document.getElementById("logout-btn").addEventListener("click", () => {
//       // Créer un formulaire pour la déconnexion
//       const form = document.createElement('form');
//       form.method = 'POST';
//       form.action = '/logout';
//       const csrf = document.createElement('input');
//       csrf.type = 'hidden';
//       csrf.name = '_token';
//       csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
//       form.appendChild(csrf);
//       document.body.appendChild(form);
//       form.submit();
//     });
//   } else {
//     // Bouton connexion/inscription (si pas connecté)
//     userMenu.innerHTML = `
//       <a href="#" class="btn btn-outline-light" onclick="openPopup()">Connexion/Inscription</a>
//     `;
//   }
// });
// // header.js
