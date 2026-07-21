document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".search-form");
    if (!form) return;
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const roomType = document.getElementById("roomType").value;
        const guests = document.getElementById("guests").value;
        const checkIn = document.getElementById("checkIn").value;
        const checkOut = document.getElementById("checkOut").value;

        // Validation
        if (checkIn && checkOut && checkOut < checkIn) {
            alert("Check-out date cannot be before check-in.");
            return;
        }

        // Save search data
        const searchData = {
            roomType,
            guests,
            checkIn,
            checkOut
        };
        localStorage.setItem(
            "roomSearch",
            JSON.stringify(searchData)
        );

        // Go to Rooms page
        window.location.href = "rooms.html";
    });
});