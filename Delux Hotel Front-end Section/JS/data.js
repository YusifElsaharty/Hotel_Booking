// Room Data
const rooms = [
    {
        id: 1,
        name: "Deluxe Room",
        type: "Deluxe",
        price: 120,
        capacity: 2,
        beds: 1,
        bedType: "King Bed",
        rating: 4.9,
        reviews: 328,
        bookings: 58,
        available: true,
        description:
            "A modern deluxe room featuring a king-size bed, private balcony, smart TV, high-speed Wi-Fi, minibar, and complimentary breakfast.",
        amenities: [
            "Free Wi-Fi",
            "Air Conditioning",
            "Breakfast Included",
            "Smart TV",
            "Mini Bar",
            "Balcony"
        ],
        images: [
            "images/rooms/deluxe-1.jpg",
            "images/rooms/deluxe-2.jpg",
            "images/rooms/deluxe-3.jpg"
        ]
    },

    {
        id: 2,
        name: "Family Room",
        type: "Family",
        price: 200,
        capacity: 4,
        beds: 2,
        bedType: "Queen Beds",
        rating: 4.8,
        reviews: 261,
        bookings: 46,
        available: true,
        description:
            "Perfect for families, offering two queen beds, a spacious sitting area, and complimentary breakfast.",
        amenities: [
            "Free Wi-Fi",
            "Breakfast",
            "Coffee Machine",
            "TV",
            "Safe Box",
            "Family Lounge"
        ],
        images: [
            "images/rooms/family-1.jpg",
            "images/rooms/family-2.jpg",
            "images/rooms/family-3.jpg"
        ]
    },

    {
        id: 3,
        name: "Luxury Suite",
        type: "Suite",
        price: 350,
        capacity: 2,
        beds: 1,
        bedType: "King Bed",
        rating: 5.0,
        reviews: 511,
        bookings: 72,
        available: true,
        description:
            "Luxury suite with a private living room, panoramic sea view, premium furnishings, and exclusive services.",
        amenities: [
            "Sea View",
            "Jacuzzi",
            "Smart TV",
            "Mini Bar",
            "Private Lounge",
            "Breakfast"
        ],
        images: [
            "images/rooms/suite-1.jpg",
            "images/rooms/suite-2.jpg",
            "images/rooms/suite-3.jpg"
        ]
    },

    {
        id: 4,
        name: "Single Room",
        type: "Single",
        price: 80,
        capacity: 1,
        beds: 1,
        bedType: "Single Bed",
        rating: 4.6,
        reviews: 190,
        bookings: 33,
        available: true,
        description:
            "A comfortable room designed for solo travelers with all essential facilities.",
        amenities: [
            "Wi-Fi",
            "TV",
            "Desk",
            "Air Conditioning",
            "Private Bathroom"
        ],
        images: [
            "images/rooms/single-1.jpg",
            "images/rooms/single-2.jpg",
            "images/rooms/single-3.jpg"
        ]
    },

    {
        id: 5,
        name: "Presidential Suite",
        type: "Presidential",
        price: 550,
        capacity: 6,
        beds: 3,
        bedType: "King Beds",
        rating: 5.0,
        reviews: 145,
        bookings: 20,
        available: false,
        description:
            "Our finest accommodation featuring three luxury bedrooms, a private dining room, jacuzzi, and personal butler service.",
        amenities: [
            "Private Pool",
            "Jacuzzi",
            "Dining Room",
            "Butler Service",
            "Luxury Bathroom",
            "Private Balcony"
        ],
        images: [
            "images/rooms/presidential-1.jpg",
            "images/rooms/presidential-2.jpg",
            "images/rooms/presidential-3.jpg"
        ]
    },

    {
        id: 6,
        name: "Ocean View Room",
        type: "Deluxe",
        price: 180,
        capacity: 2,
        beds: 1,
        bedType: "King Bed",
        rating: 4.9,
        reviews: 289,
        bookings: 41,
        available: true,
        description:
            "Wake up to breathtaking ocean views with modern luxury and comfort.",
        amenities: [
            "Ocean View",
            "Balcony",
            "Wi-Fi",
            "Breakfast",
            "Mini Bar"
        ],
        images: [
            "images/rooms/ocean-1.jpg",
            "images/rooms/ocean-2.jpg",
            "images/rooms/ocean-3.jpg"
        ]
    }
];

// Hotel Services
const services = [
    {
        icon: "fa-wifi",
        title: "Free Wi-Fi"
    },
    {
        icon: "fa-person-swimming",
        title: "Swimming Pool"
    },
    {
        icon: "fa-spa",
        title: "Luxury Spa"
    },
    {
        icon: "fa-dumbbell",
        title: "Fitness Center"
    },
    {
        icon: "fa-utensils",
        title: "Restaurant"
    },
    {
        icon: "fa-square-parking",
        title: "Free Parking"
    },
    {
        icon: "fa-bell-concierge",
        title: "24/7 Room Service"
    },
    {
        icon: "fa-plane-departure",
        title: "Airport Shuttle"
    }
];

// Testimonials
const testimonials = [
    {
        name: "Sarah Johnson",
        rating: 5,
        image: "images/users/user1.jpg",
        review:
            "Amazing hotel! Friendly staff, beautiful rooms, and excellent service."
    },
    {
        name: "Ahmed Hassan",
        rating: 5,
        image: "images/users/user2.jpg",
        review:
            "One of the best hotels I've stayed in. Everything exceeded my expectations."
    },
    {
        name: "Emily Davis",
        rating: 5,
        image: "images/users/user3.jpg",
        review:
            "Highly recommended. Clean rooms, luxury atmosphere, and fantastic food."
    }
];

// Statistics
const hotelStats = {
    rooms: 120,
    guests: 6500,
    bookings: 980,
    awards: 35
};

// Initialize Local Storage
if (!localStorage.getItem("bookings")) {
    localStorage.setItem("bookings", JSON.stringify([]));
}

if (!localStorage.getItem("favorites")) {
    localStorage.setItem("favorites", JSON.stringify([]));
}

if (!localStorage.getItem("theme")) {
    localStorage.setItem("theme", "light");
}

// Search Helper
function getSearchFilters() {
    return JSON.parse(
        localStorage.getItem("roomSearch")
    ) || {};
}