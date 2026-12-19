/* =========================
   PROMOTIONAL SLIDER
========================= */

// Get slides and dots
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

// Navigation buttons
const nextButton = document.querySelector(".next");
const prevButton = document.querySelector(".prev");

// Current slide
let currentSlide = 0;

// Display slide
function showSlide(index) {

    slides.forEach(slide => {
        slide.classList.remove("active");
    });

    dots.forEach(dot => {
        dot.classList.remove("active");
    });

    slides[index].classList.add("active");
    dots[index].classList.add("active");

    currentSlide = index;
}

// Next slide
function nextSlide() {

    currentSlide++;

    if (currentSlide >= slides.length) {
        currentSlide = 0;
    }

    showSlide(currentSlide);
}

// Previous slide
function previousSlide() {

    currentSlide--;

    if (currentSlide < 0) {
        currentSlide = slides.length - 1;
    }

    showSlide(currentSlide);
}

// Next button
nextButton.addEventListener("click", nextSlide);

// Previous button
prevButton.addEventListener("click", previousSlide);

// Dots navigation
dots.forEach((dot, index) => {

    dot.addEventListener("click", () => {
        showSlide(index);
    });

});

// Automatic sliding every 4 seconds
setInterval(nextSlide, 4000);