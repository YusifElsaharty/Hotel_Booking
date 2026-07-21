// Get favorites from Local Storage
function getFavorites() {
    return JSON.parse(localStorage.getItem("favorites")) || [];
}

// Save favorites
function saveFavorites(favorites) {
    localStorage.setItem("favorites", JSON.stringify(favorites));
}

// Check if room is favorite
function isFavorite(roomId) {
    return getFavorites().includes(roomId);
}

// Toggle favorite
function toggleFavorite(roomId, button) {
    let favorites = getFavorites();
    if (favorites.includes(roomId)) {
        favorites = favorites.filter(id => id !== roomId);
    } else {
        favorites.push(roomId);
    }
    saveFavorites(favorites);
    updateFavoriteButton(button, roomId);
}

// Update button appearance
function updateFavoriteButton(button, roomId) {
    const icon = button.querySelector("i");
    if (!icon) return;
    if (isFavorite(roomId)) {
        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");
        button.classList.add("active");
    } else {
        icon.classList.remove("fa-solid");
        icon.classList.add("fa-regular");
        button.classList.remove("active");
    }
}

// Initialize buttons
function initializeFavorites() {
    const buttons = document.querySelectorAll(".favorite-btn");
    buttons.forEach(button => {
        const roomId = Number(button.dataset.id);
        updateFavoriteButton(button, roomId);
        button.addEventListener("click", () => {
            toggleFavorite(roomId, button);
        });
    });
}

// Run after page loads
document.addEventListener("DOMContentLoaded", () => {
    initializeFavorites();
});