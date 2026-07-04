const backTop = document.getElementById("backTop");
window.addEventListener("scroll", () => {
    if (window.scrollY > 300) {
        backTop.classList.add("show");
    } else {
        backTop.classList.remove("show");
    }
});

backTop.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});

const navbar = document.querySelector(".navbar");
window.addEventListener("scroll", () => {
    if (window.scrollY > 40) {
        navbar.classList.add("scrolled");
    }
    else {
        navbar.classList.remove("scrolled");
    }
});

const reveals = document.querySelectorAll(".reveal");
const revealElements = () => {
    reveals.forEach(reveal => {
        const top = reveal.getBoundingClientRect().top;
        const visible = window.innerHeight - 80;
        if (top < visible) {
            reveal.classList.add("active");
        }
    });

};

revealElements();

window.addEventListener("scroll", revealElements);

function togglePassword(targetId = 'password') {
    const password = document.getElementById(targetId);

    if (!password) return;
    password.type = password.type === "password"
        ? "text"
        : "password";

    const button = password.closest('.input-group')?.querySelector('.password-toggle');

    if (button) {
        const icon = button.querySelector('i');

        if (icon) {
            icon.className = password.type === "password"
                ? 'bi bi-eye'
                : 'bi bi-eye-slash';
        }
    }

}