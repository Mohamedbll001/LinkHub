/* FAQ */
const questions = document.querySelectorAll(".faq-question");
questions.forEach((question) => {
    question.addEventListener("click", () => {
        const item = question.closest(".faq-item");
        const isopen = item.classList.toggle("open");
        questions.setAttribute("aria-expanded", isopen);
    });
});

/* nav bar if width < 700px */
const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");
menuToggle.addEventListener("click", () => {
    const isopen = navMenu.classList.toggle("open");
    menuToggle.setAttribute("rah-mafto7", isopen);
    if (isopen) {
        menuToggle.setAttribute("aria-label", "close menu");
    } else {
        menuToggle.setAttribute("aria-label", "open menu");
    }
});

/* fix nav bar */
/* Navbar Scroll & Back to Top */

const navbar = document.getElementById("navbar");
const backToTop = document.getElementById("backToTop");
function handleScroll() {
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
    if (window.scrollY > 300) {
        backToTop.classList.add("show");
    } else {
        backToTop.classList.remove("show");
    }
}
window.addEventListener("scroll", handleScroll);
handleScroll();
backToTop.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});

/* themes */
const themes = [
    { id: "purple", name: "Purple" },
    { id: "ocean", name: "Ocean" },
    { id: "emerald", name: "Emerald" },
    { id: "pink", name: "Pink" },
    { id: "sunset", name: "Sunset" }
];
const themeButtons = document.getElementById("themeButtons");
function applyTheme(themeId) {
    document.documentElement.setAttribute(
        "data-theme",
        themeId
    );
    writedata(KEYS.theme, themeId);
}
themes.forEach((theme) => {
    const button = document.createElement("button");
    button.setAttribute("aria-label", theme.name);
    button.setAttribute("title", theme.name);
    button.classList.add("theme-btn");
    button.setAttribute("data-theme", theme.id);
    button.addEventListener("click", () => {
        applyTheme(theme.id);
    });
    themeButtons.appendChild(button);
});
const savedTheme = readdata(KEYS.theme, "purple");
applyTheme(savedTheme);

/* Animated Counters */

const counters = document.querySelectorAll("[data-count]");
counters.forEach((counter) => {
    const target = Number(counter.dataset.count);
    let count = 0;
    const timer = setInterval(() => {
        count++;
        counter.textContent = count;
        if (count >= target) {
            clearInterval(timer);
        }
    }, 1000 / target);
});

/* reavale */

const reavalElements = document.querySelectorAll(".reveal");
const observer = new IntersectionObserver((entries) =>{
    entries.forEach((entry) =>{
        if(entry.isIntersecting) {
            entry.target.classList.add("visible");
            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.15
});

reavalElements.forEach((Element) =>{
    observer.observe(Element);
});