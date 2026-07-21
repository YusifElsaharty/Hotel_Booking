let bookings = JSON.parse(localStorage.getItem("bookings")) || [];
document.addEventListener("DOMContentLoaded", () => {
    displayBookings();
    updateStats();
    document
        .getElementById("searchBooking")
        .addEventListener("input", searchBookings);
    document
        .getElementById("exportCSV")
        .addEventListener("click", exportCSV);
});

// Display bookings
function displayBookings(data = bookings) {
    const table = document.getElementById("bookingTable");
    table.innerHTML = "";
    if (data.length === 0) {
        table.innerHTML = `
            <tr>
                <td colspan="7">No bookings found.</td>
            </tr>
        `;
        return;
    }
    data.forEach(booking => {
        table.innerHTML += `
            <tr>
                <td>${booking.guestName}</td>
                <td>${booking.roomName}</td>
                <td>${booking.guests}</td>
                <td>${booking.checkIn}</td>
                <td>${booking.checkOut}</td>
                <td>${booking.total}</td>
                <td>
                    <button
                        class="delete-btn"
                        onclick="deleteBooking(${booking.id})">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    });

}

// Delete booking
function deleteBooking(id) {
    if (!confirm("Delete this booking?")) return;
    bookings = bookings.filter(b => b.id !== id);
    localStorage.setItem(
        "bookings",
        JSON.stringify(bookings)
    );
    displayBookings();
    updateStats();
}

// Search
function searchBookings() {
    const value = this.value.toLowerCase();
    const filtered = bookings.filter(booking =>
        booking.guestName.toLowerCase().includes(value) ||
        booking.roomName.toLowerCase().includes(value)
    );
    displayBookings(filtered);
}

// Statistics
function updateStats() {
    document.getElementById("totalBookings").textContent =
        bookings.length;
    const totalGuests = bookings.reduce(
        (sum, booking) =>
            sum + Number(booking.guests),
        0
    );
    document.getElementById("totalGuests").textContent =
        totalGuests;
}

// Export CSV
function exportCSV() {
    let csv =
        "Guest,Room,Guests,CheckIn,CheckOut,Total\n";
    bookings.forEach(booking => {
        csv +=
            `${booking.guestName},` +
            `${booking.roomName},` +
            `${booking.guests},` +
            `${booking.checkIn},` +
            `${booking.checkOut},` +
            `${booking.total}\n`;
    });
    const blob = new Blob([csv], {
        type: "text/csv"
    });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = "bookings.csv";
    link.click();
    URL.revokeObjectURL(url);
}