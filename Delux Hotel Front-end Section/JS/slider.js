// Hero Slider
const slides = document.querySelectorAll(".slide");
const slider = document.querySelector(".slider");
let currentSlide = 0;
let autoSlide;

// Show Slide
function showSlide(index) {
    slides.forEach(slide => {
        slide.classList.remove("active");
    });
    slides[index].classList.add("active");
    updateDots();
}

// Next
function nextSlide() {
    currentSlide++;
    if (currentSlide >= slides.length) {
        currentSlide = 0;
    }
    showSlide(currentSlide);
}

// Previous
function previousSlide() {
    currentSlide--;
    if (currentSlide < 0) {
        currentSlide = slides.length - 1;
    }
    showSlide(currentSlide);
}

// Auto Slide
function startSlider() {
    autoSlide = setInterval(nextSlide, 5000);
}

// Stop Slider
function stopSlider() {
    clearInterval(autoSlide);
}

// Create Navigation Dots
function createDots() {
    if (!slider || slides.length === 0) return;
    const dotsContainer = document.createElement("div");
    dotsContainer.className = "slider-dots";
    slides.forEach((slide, index) => {
        const dot = document.createElement("button");
        dot.className = "slider-dot";
        if (index === 0) {
            dot.classList.add("active");
        }
        dot.addEventListener("click", () => {
            currentSlide = index;
            showSlide(currentSlide);
            stopSlider();
            startSlider();
        });
        dotsContainer.appendChild(dot);
    });
    slider.appendChild(dotsContainer);
}

// Update Dots
function updateDots() {
    const dots = document.querySelectorAll(".slider-dot");
    dots.forEach(dot => {
        dot.classList.remove("active");
    });
    if (dots[currentSlide]) {
        dots[currentSlide].classList.add("active");
    }
}

// Create Arrows
function createArrows() {
    if (!slider) return;
    const prev = document.createElement("button");
    prev.className = "slider-arrow prev";
    prev.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
    prev.addEventListener("click", () => {
        previousSlide();
        stopSlider();
        startSlider();
    });
    const next = document.createElement("button");
    next.className = "slider-arrow next";
    next.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
    next.addEventListener("click", () => {
        nextSlide();
        stopSlider();
        startSlider();
    });
    slider.appendChild(prev);
    slider.appendChild(next);
}

// Keyboard Support
document.addEventListener("keydown", e => {
    if (e.key === "ArrowLeft") {
        previousSlide();
    }
    if (e.key === "ArrowRight") {
        nextSlide();
    }
});

// Initialize
if (slides.length > 0) {
    createDots();
    createArrows();
    showSlide(currentSlide);
    startSlider();
    slider.addEventListener("mouseenter", stopSlider);
    slider.addEventListener("mouseleave", startSlider);
}