function openPopup() {
    const overlay = document.getElementById("popupOverlay");
    if (overlay) overlay.classList.remove("d-none");
}

function closePopup() {
    const overlay = document.getElementById("popupOverlay");
    if (overlay) overlay.classList.add("d-none");
}

function switchTab(tab) {
    const loginTab = document.getElementById("loginTab");
    const signupTab = document.getElementById("signupTab");
    const loginForm = document.getElementById("loginForm");
    const signupForm = document.getElementById("signupForm");

    if (!loginTab || !signupTab || !loginForm || !signupForm) return;

    if (tab === "login") {
        loginTab.classList.add("active");
        signupTab.classList.remove("active");
        loginForm.classList.remove("d-none");
        signupForm.classList.add("d-none");
    } else {
        signupTab.classList.add("active");
        loginTab.classList.remove("active");
        signupForm.classList.remove("d-none");
        loginForm.classList.add("d-none");
    }
}

// event listeners guarded
const registerBtn = document.getElementById("register-btn");
if (registerBtn) {
    registerBtn.addEventListener("click", function (e) {
        e.preventDefault();

        const form = document.getElementById("signupForm");
        if (form) {
            form.action = "/register";
            form.method = "POST";
            form.submit();
        }
    });
}

const loginBtn = document.getElementById("login-btn");
if (loginBtn) {
    loginBtn.addEventListener("click", function (e) {
        e.preventDefault();

        const form = document.getElementById("loginForm");
        if (form) {
            form.action = "/login";
            form.method = "POST";
            form.submit();
        }
    });
}

// expose to window so inline handlers (if any) still work
window.openPopup = openPopup;
window.closePopup = closePopup;
window.switchTab = switchTab;
