import "./bootstrap";

import "./admin-image-editor";

document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".hero-slide");
    const dots = document.querySelectorAll("#slideIndicators button");

    const next = document.getElementById("nextSlide");
    const prev = document.getElementById("prevSlide");

    if (!slides.length) return;

    let currentSlide = 0;
    let interval;

    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.toggle("hidden", i !== currentSlide);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle("bg-[#24583B]", i === currentSlide);
            dot.classList.toggle("bg-gray-400", i !== currentSlide);
            dot.classList.toggle("w-7", i === currentSlide);
            dot.classList.toggle("w-2", i !== currentSlide);
        });
    }

    function startAutoPlay() {
        clearInterval(interval);

        interval = setInterval(() => {
            showSlide(currentSlide + 1);
        }, 5000);
    }

    next?.addEventListener("click", () => {
        showSlide(currentSlide + 1);
        startAutoPlay();
    });

    prev?.addEventListener("click", () => {
        showSlide(currentSlide - 1);
        startAutoPlay();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
            showSlide(index);
            startAutoPlay();
        });
    });

    showSlide(0);
    startAutoPlay();
});

document.addEventListener("DOMContentLoaded", function () {
    // Mobile main menu
    const menuToggle = document.getElementById("menuToggle");
    const mobileMenu = document.getElementById("mobileMenu");

    menuToggle?.addEventListener("click", function () {
        mobileMenu.classList.toggle("hidden");

        const isOpen = !mobileMenu.classList.contains("hidden");
        menuToggle.setAttribute("aria-expanded", isOpen);
        menuToggle.setAttribute(
            "aria-label",
            isOpen ? "Close menu" : "Open menu",
        );
    });

    // Mobile categories dropdown
    const categoryToggle = document.getElementById("mobileCategoryToggle");
    const categoryMenu = document.getElementById("mobileCategoryMenu");
    const categoryArrow = document.getElementById("mobileCategoryArrow");

    categoryToggle?.addEventListener("click", function () {
        categoryMenu.classList.toggle("hidden");

        const isOpen = !categoryMenu.classList.contains("hidden");
        categoryToggle.setAttribute("aria-expanded", isOpen);
        categoryArrow.textContent = isOpen ? "⌃" : "⌄";
    });
});
