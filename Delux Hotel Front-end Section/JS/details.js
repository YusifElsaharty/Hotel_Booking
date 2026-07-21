document.addEventListener("DOMContentLoaded", () => {
    loadRoom();
});

function loadRoom() {
    const params = new URLSearchParams(window.location.search);
    const id = Number(params.get("id"));
    const room = rooms.find(r => r.id === id);
    if (!room) {
        window.location.href = "rooms.html";
        return;
    }
    displayRoom(room);
    displayGallery(room);
    displayRelated(room);
}

function displayRoom(room) {
    const info = document.getElementById("roomInfo");
    info.innerHTML = `
        <h2>${room.name}</h2>
        <div class="rating">
             ${room.rating}
            (${room.reviews} Reviews)
        </div>
        <h3 class="price">
            $${room.price}
            <small>/night</small>
        </h3>
        <p>
            ${room.description}
        </p>
        <div class="room-meta">
            <span>
                <i class="fa-solid fa-user-group"></i>
                ${room.capacity} Guests
            </span>
            <span>
                <i class="fa-solid fa-bed"></i>
                ${room.bedType}
            </span>
        </div>
        <h4>Amenities</h4>
        <ul class="amenities">
            ${room.amenities
                .map(item => `<li>${item}</li>`)
                .join("")}
        </ul>
        <div class="action-buttons">
            <a
                href="booking.html?id=${room.id}"
                class="btn">
                Book Now
            </a>
            <button
                class="favorite-btn"
                data-id="${room.id}">
                <i class="fa-regular fa-heart"></i>
            </button>
        </div>
    `;
    initializeFavorites();
}

function displayGallery(room) {
    const mainImage = document.getElementById("mainImage");
    const gallery = document.getElementById("thumbnailGallery");
    mainImage.src = room.images[0];
    gallery.innerHTML = room.images.map(image => `
        <img
            src="${image}"
            class="thumb"
            alt="${room.name}">
    `).join("");
    const thumbs = gallery.querySelectorAll(".thumb");
    thumbs.forEach(img => {
        img.addEventListener("click", () => {
            mainImage.src = img.src;
        });
    });
}

function displayRelated(room) {
    const container = document.getElementById("relatedRooms");
    const related = rooms
        .filter(r => r.type === room.type && r.id !== room.id)
        .slice(0,3);
    container.innerHTML = related.map(r => `
        <article class="room-card">
            <img src="${r.images[0]}">
            <div class="room-content">
                <h3>${r.name}</h3>
                <p>$${r.price}/night</p>
                <a
                    href="room-details.html?id=${r.id}"
                    class="btn">
                    View
                </a>
            </div>
        </article>
    `).join("");
}