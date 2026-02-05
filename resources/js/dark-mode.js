const toggleDark = document.getElementById("toggle-dark");
const darkIcon = document.getElementById("dark-icon");

// Appliquer le thème sauvegardé au chargement (si l'icône existe)
if (localStorage.getItem("theme") === "dark") {
  document.body.classList.add("dark-mode");
  if (darkIcon && darkIcon.classList) {
    darkIcon.classList.replace("bi-moon", "bi-sun");
  }
}

// Toggle au clic (si le bouton existe)
if (toggleDark) {
  toggleDark.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
      localStorage.setItem("theme", "dark");
      if (darkIcon && darkIcon.classList) darkIcon.classList.replace("bi-moon", "bi-sun");
    } else {
      localStorage.setItem("theme", "light");
      if (darkIcon && darkIcon.classList) darkIcon.classList.replace("bi-sun", "bi-moon");
    }
  });
}

// Appliquer le mode sombre au chargement si activé (compatibilité key)
window.addEventListener("DOMContentLoaded", () => {
  if (localStorage.getItem("darkMode") === "true") {
    document.body.classList.add("dark");
  }
});
