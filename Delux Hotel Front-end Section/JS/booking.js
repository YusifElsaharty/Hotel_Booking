let selectedRoom = null;

// Initialize

document.addEventListener("DOMContentLoaded", () => {
    loadRoomSummary();
    document
        .getElementById("bookingForm")
        .addEventListener("submit", saveBooking);
});

// Load Selected Room
function loadRoomSummary() {
    const params = new URLSearchParams(window.location.search);
    const roomId = Number(params.get("id"));
    selectedRoom = rooms.find(room => room.id === roomId);
    if (!selectedRoom) {
        window.location.href = "rooms.html";
        return;
    }

    document.getElementById("bookingSummary").innerHTML = `
        <img
            src="${selectedRoom.images[0]}"
            alt="${selectedRoom.name}"
            class="summary-image">
        <h2>${selectedRoom.name}</h2>
        <p>${selectedRoom.description}</p>
        <hr>
        <div class="summary-row">
            <span>Price / Night</span>
            <strong>$${selectedRoom.price}</strong>
        </div>
        <div class="summary-row">

            <span>Capacity</span>
            <strong>${selectedRoom.capacity} Guests</strong>
        </div>
        <div class="summary-row">
            <span>Rating</span>
            <strong>${selectedRoom.rating} ⭐</strong>
        </div>
        <div class="summary-row total">
            <span>Total</span>
            <strong id="totalPrice">$0</strong>
        </div>
    `;
    updatePrice();
}

// Calculate Price
function updatePrice() {
    const checkIn = document.getElementById("checkIn");
    const checkOut = document.getElementById("checkOut");
    checkIn.addEventListener("change", calculate);
    checkOut.addEventListener("change", calculate);
}

function calculate() {
    const checkInDate = new Date(
        document.getElementById("checkIn").value
    );

    const checkOutDate = new Date(
        document.getElementById("checkOut").value
    );

    if (
        isNaN(checkInDate) ||
        isNaN(checkOutDate)
    ) return;
    const nights =
        (checkOutDate - checkInDate)
        / (1000 * 60 * 60 * 24);
    const total = nights * selectedRoom.price;
    document.getElementById("totalPrice").textContent =
        "$" + total;
}

// Save Booking
function saveBooking(e) {
    e.preventDefault();
    const checkIn = document.getElementById("checkIn").value;
    const checkOut = document.getElementById("checkOut").value;
    if (new Date(checkOut) <= new Date(checkIn)) {
        alert("Check-out date must be after check-in.");
        return;
    }

    const booking = {
        id: Date.now(),
        roomId: selectedRoom.id,
        roomName: selectedRoom.name,
        guestName:
            document.getElementById("fullName").value,
        email:
            document.getElementById("email").value,
        phone:
            document.getElementById("phone").value,
        guests:
            document.getElementById("guests").value,
        checkIn,
        checkOut,
        total:
            document
                .getElementById("totalPrice")
                .textContent
    };
    const bookings =
        JSON.parse(localStorage.getItem("bookings"))
        || [];
    bookings.push(booking);
    localStorage.setItem(
        "bookings",
        JSON.stringify(bookings)
    );
    showModal();
}

// Success Modal
function showModal() {
    const modal = document.getElementById("bookingModal");
    modal.classList.add("active");
}

document
    .getElementById("closeModal")
    .addEventListener("click", () => {
        window.location.href = "index.html";
    });