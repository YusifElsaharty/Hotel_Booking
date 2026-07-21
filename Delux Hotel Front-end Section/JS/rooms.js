let filteredRooms = [...rooms];

// Initialize
document.addEventListener("DOMContentLoaded", () => {
    loadSearchFilters();
    displayRooms(filteredRooms);
    initializeFilters();
});

// Display Rooms
function displayRooms(roomList) {
    const container = document.getElementById("roomsContainer");
    if (!container) return;
    if (roomList.length === 0) {
        container.innerHTML = `
            <div class="no-results">
                <i class="fa-solid fa-bed"></i>
                <h2>No Rooms Found</h2>
                <p>Try changing your search filters.</p>
            </div>
        `;
        return;
    }
    container.innerHTML = roomList.map(room => {
        const stars = "★".repeat(Math.floor(room.rating));
        return `
        <article class="room-card">
            <div class="room-image">
                <img
                    src="${room.images[0]}"
                    alt="${room.name}"
                    loading="lazy">
                <button
                    class="favorite-btn"
                    data-id="${room.id}">
                    <i class="fa-regular fa-heart"></i>
                </button>
                <span class="badge ${room.available ? "available" : "booked"}">
                    ${room.available ? "Available" : "Booked"}
                </span>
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
                <p>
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
    initializeFavorites();
}

// Homepage Search
function loadSearchFilters() {
    const search = getSearchFilters();
    if (!search.roomType) return;
    filteredRooms = rooms.filter(room => {
        const typeMatch =
            search.roomType === "" ||
            room.type === search.roomType;
        const guestMatch =
            search.guests === "" ||
            room.capacity >= parseInt(search.guests);
        return typeMatch && guestMatch;
    });
}

// Filters
function initializeFilters() {
    const type = document.getElementById("filterType");
    const guests = document.getElementById("filterGuests");
    const sort = document.getElementById("sortRooms");
    const search = document.getElementById("roomSearch");
    type.addEventListener("change", filterRooms);
    guests.addEventListener("change", filterRooms);
    sort.addEventListener("change", filterRooms);
    search.addEventListener("input", filterRooms);
}

// Filter Rooms
function filterRooms() {
    const type = document.getElementById("filterType").value;
    const guests = document.getElementById("filterGuests").value;
    const search =
        document
            .getElementById("roomSearch")
            .value
            .toLowerCase();
    const sort =
        document
            .getElementById("sortRooms")
            .value;
    filteredRooms = rooms.filter(room => {
        const typeMatch =
            type === "all" ||
            room.type === type;
        const guestMatch =
            guests === "all" ||
            room.capacity >= Number(guests);
        const searchMatch =
            room.name
                .toLowerCase()
                .includes(search);
        return typeMatch &&
               guestMatch &&
               searchMatch;
    });
    switch (sort) {
        case "price-low":
            filteredRooms.sort((a, b) => a.price - b.price);
            break;
        case "price-high":
            filteredRooms.sort((a, b) => b.price - a.price);
            break;
        case "rating":
            filteredRooms.sort((a, b) => b.rating - a.rating);
            break;
        default:
            filteredRooms.sort((a, b) => b.bookings - a.bookings);
    }
    displayRooms(filteredRooms);
}