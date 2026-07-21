// Dark Mode

const themeButton = document.getElementById("themeBtn");
const themeIcon = themeButton?.querySelector("i");

// Load saved theme
function loadTheme() {
    const savedTheme = localStorage.getItem("theme") || "light";
    document.body.classList.toggle("dark-mode", savedTheme === "dark");
    updateThemeIcon(savedTheme);
}

// Toggle theme
function toggleTheme() {
    const isDark = document.body.classList.toggle("dark-mode");
    const theme = isDark ? "dark" : "light";
    localStorage.setItem("theme", theme);
    updateThemeIcon(theme);
}

// Update icon
function updateThemeIcon(theme) {
    if (!themeIcon) return;
    themeIcon.className = theme === "dark"
        ? "fa-solid fa-sun"
        : "fa-solid fa-moon";
}

// Event Listener
themeButton?.addEventListener("click", toggleTheme);

// Initialize
loadTheme();