
// Confirm that JavaScript is loaded.
console.log("Welcome JS is connected!");

// Highlight the section currently visible.
const sections = document.querySelectorAll(".hero-section, .auth-section, .video-section");

if ("IntersectionObserver" in window && sections.length) {
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            sections.forEach((section) => section.classList.remove("active-section"));
            entry.target.classList.add("active-section");
        });
    }, { threshold: 0.55 });

    sections.forEach((section) => sectionObserver.observe(section));
}

// Scroll to the login section and show the selected form.
function goToLogin(type) {
    document.getElementById("login")?.scrollIntoView({ behavior: "smooth" });
    setTimeout(() => type === "register" ? showRegister() : showLogin(), 500);
}

// Show the login form.
function showLogin() {
    const title = document.getElementById("formTitle");
    const subtitle = document.getElementById("formSubtitle");
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    if (!title || !subtitle || !loginForm || !registerForm) return;

    title.classList.add("text-switch");
    subtitle.classList.add("text-switch");

    setTimeout(() => {
        loginForm.classList.add("active-form");
        registerForm.classList.remove("active-form");
        document.getElementById("signInTab")?.classList.add("active");
        document.getElementById("registerTab")?.classList.remove("active");
        title.textContent = "Welcome back";
        subtitle.textContent = "Sign in to pick up where your team left off.";
        title.classList.remove("text-switch");
        subtitle.classList.remove("text-switch");
    }, 200);
}

// Show the registration form.
function showRegister() {
    const title = document.getElementById("formTitle");
    const subtitle = document.getElementById("formSubtitle");
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    if (!title || !subtitle || !loginForm || !registerForm) return;

    title.classList.add("text-switch");
    subtitle.classList.add("text-switch");

    setTimeout(() => {
        loginForm.classList.remove("active-form");
        registerForm.classList.add("active-form");
        document.getElementById("signInTab")?.classList.remove("active");
        document.getElementById("registerTab")?.classList.add("active");
        title.textContent = "Create account";
        subtitle.textContent = "Create your ProjectManager workspace account.";
        title.classList.remove("text-switch");
        subtitle.classList.remove("text-switch");
    }, 200);
}

// Toggle password visibility.
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (!input || !button) return;

    const show = input.type === "password";
    input.type = show ? "text" : "password";
    button.textContent = show ? "◉" : "👁";
}

// Connect buttons and reveal the authentication form.
document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("loginButton")?.addEventListener("click", () => goToLogin("login"));
    document.getElementById("registerButton")?.addEventListener("click", () => goToLogin("register"));
    document.getElementById("signInTab")?.addEventListener("click", showLogin);
    document.getElementById("registerTab")?.addEventListener("click", showRegister);

    document.querySelectorAll(".password-toggle").forEach((button) => {
        button.addEventListener("click", () => togglePassword(button.dataset.target, button));
    });

    document.querySelector(".show-register-link")?.addEventListener("click", (event) => {
        event.preventDefault();
        showRegister();
    });

    document.querySelector(".show-login-link")?.addEventListener("click", (event) => {
        event.preventDefault();
        showLogin();
    });

    const authSection = document.querySelector(".auth-section");
    const formContainer = document.querySelector(".form-container");

    if ("IntersectionObserver" in window && authSection && formContainer) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) formContainer.classList.add("show-form");
            });
        }, { threshold: 0.25 });

        observer.observe(authSection);
    }
});
