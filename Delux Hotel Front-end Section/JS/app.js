// Main Application
document.addEventListener("DOMContentLoaded", () => {
    displayFeaturedRooms();
    displayServices();
    displayTestimonials();
    animateCounters();
    initializeFavorites();
});

// Display Top 4 Featured Rooms
function displayFeaturedRooms() {
    const container = document.getElementById("featuredRooms");
    if (!container) return;
    const featuredRooms = [...rooms]
        .sort((a, b) => b.bookings - a.bookings)
        .slice(0, 4);
    container.innerHTML = featuredRooms.map(room => {
        const stars = "★".repeat(Math.floor(room.rating))
                    + "☆".repeat(5 - Math.floor(room.rating));
        const badge = room.available
            ? `<span class="badge available">Available</span>`
            : `<span class="badge booked">Fully Booked</span>`;
        const amenities = room.amenities
            .slice(0, 3)
            .map(item => `<li>${item}</li>`)
            .join("");
        return `
        <article class="room-card">
            <div class="room-image">
                <img
                    src="${room.images[0]}"
                    alt="${room.name}"
                    loading="lazy">
                <div class="room-overlay">
                    <button
                        class="favorite-btn"
                        data-id="${room.id}"
                        aria-label="Add to favorites">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    ${badge}
                </div>
            </div>
            <div class="room-content">
                <div class="room-title">
                    <h3>${room.name}</h3>
                    <span class="price">
                        $${room.price}
                        <small>/night</small>
                    </span>
                </div>
                <div class="rating">
                    <span class="stars">
                        ${stars}
                    </span>
                    <span>
                        ${room.rating}
                        (${room.reviews})
                    </span>
                </div>
                <p class="room-description">
                    ${room.description}
                </p>
                <div class="room-details">
                    <span>
                        <i class="fa-solid fa-user-group"></i>
                        ${room.capacity} Guests
                    </span>
                    <span>
                        <i class="fa-solid fa-bed"></i>
                        ${room.bedType}
                    </span>
                </div>
                <ul class="amenities">
                    ${amenities}
                </ul>
                <div class="room-footer">
                    <a
                        href="room-details.html?id=${room.id}"
                        class="btn">
                        View Details
                    </a>
                    <a
                        href="booking.html?id=${room.id}"
                        class="btn-outline">
                        Book Now
                    </a>
                </div>
            </div>
        </article>
        `;
    }).join("");
}

// Display Hotel Services
function displayServices() {
    const container = document.getElementById("servicesGrid");
    if (!container) return;
    container.innerHTML = services.map(service => `
        <div class="service-card">
            <div class="service-icon">
                <i class="fa-solid ${service.icon}"></i>
            </div>
            <h3>${service.title}</h3>
            <p>
                Enjoy premium quality
                ${service.title.toLowerCase()}
                during your stay.
            </p>
        </div>
    `).join("");
}

// Display Testimonials
function displayTestimonials() {
    const container = document.getElementById("testimonialContainer");
    if (!container) return;
    container.innerHTML = testimonials.map(person => `
        <article class="testimonial-card">
            <img
                src="${person.image}"
                alt="${person.name}">
            <h3>${person.name}</h3>
            <div class="stars">
                ⭐⭐⭐⭐⭐
            </div>
            <p>
                "${person.review}"
            </p>
        </article>
    `).join("");
}

// Animated Counter
function animateCounters() {
    const counters = document.querySelectorAll(".counter");
    counters.forEach(counter => {
        const target = Number(counter.dataset.target);
        let current = 0;
        const speed = target / 120;
        const updateCounter = () => {
            current += speed;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        updateCounter();
    });
}

// Scroll To Top
const scrollButton = document.getElementById("scrollTopBtn");

window.addEventListener("scroll", () => {

    if (!scrollButton) return;

    if (window.scrollY > 400) {

        scrollButton.classList.add("show");

    } else {

        scrollButton.classList.remove("show");

    }

});

scrollButton?.addEventListener("click", () => {

    window.scrollTo({

        top: 0,

        behavior: "smooth"

    });

});