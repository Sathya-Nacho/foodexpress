// Wait for page load
document.addEventListener("DOMContentLoaded", function () {
    /* =========================
   LIVE FOOD SEARCH
==========================*/
const searchInput = document.getElementById("searchInput");
const foodCards = document.querySelectorAll(".food-card");

if (searchInput) {
    searchInput.addEventListener("keyup", () => {
        const query = searchInput.value.toLowerCase().trim();

        foodCards.forEach(card => {
            const name = card.getAttribute("data-name");

            if (name.includes(query)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
            const visibleCards = [...foodCards].filter(card => card.style.display !== "none");
const noResults = document.getElementById("noResults");
if (noResults) {
    noResults.style.display = visibleCards.length === 0 ? "block" : "none";
}
        });
    });
}

    /* =========================
       NAVBAR SCROLL EFFECT
    ==========================*/
    const header = document.querySelector("header");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    });
    /* =========================
   HERO BACKGROUND SLIDESHOW
==========================*/
const heroImages = [
    "images/hero-bg1.jpg",
    "images/hero-bg2.jpg",
    "images/hero-bg3.jpg"
];

let currentIndex = 0;
let showingFirst = true;

const bg1 = document.getElementById("bg1");
const bg2 = document.getElementById("bg2");

if (bg1 && bg2) {
    bg1.style.backgroundImage = `url(${heroImages[0]})`;

    setInterval(() => {
        currentIndex = (currentIndex + 1) % heroImages.length;
        const nextImage = heroImages[currentIndex];

        if (showingFirst) {
            bg2.style.backgroundImage = `url(${nextImage})`;
            bg2.style.opacity = 1;
            bg1.style.opacity = 0;
        } else {
            bg1.style.backgroundImage = `url(${nextImage})`;
            bg1.style.opacity = 1;
            bg2.style.opacity = 0;
        }

        showingFirst = !showingFirst;
    }, 4000); // every 4 seconds
}


    /* =========================
       SMOOTH SCROLL MENU LINKS
    ==========================*/
    const links = document.querySelectorAll("a[href^='#']");

    links.forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();

            const target = document.querySelector(this.getAttribute("href"));

            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 70,
                    behavior: "smooth"
                });
            }
        });
    });


    /* =========================
       SCROLL REVEAL ANIMATION
    ==========================*/
    const revealElements = document.querySelectorAll(".reveal");

    function revealOnScroll() {
        const windowHeight = window.innerHeight;

        revealElements.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;

            if (elementTop < windowHeight - 100) {
                el.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();


    /* =========================
       SIMPLE CART COUNTER
    ==========================*/
    let cartCount = 0;
    const cartDisplay = document.querySelector("#cart-count");
    const addButtons = document.querySelectorAll(".add-to-cart");

    addButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            cartCount++;
            if (cartDisplay) {
                cartDisplay.innerText = cartCount;
            }
        });
    });

});
window.addEventListener("scroll", function () {
    const header = document.getElementById("header");

    if (window.scrollY > 50) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }
});