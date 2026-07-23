<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>About Us | Delux Hotel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/about.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/media.css') }}">
    </head>
    <body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fa-solid fa-hotel"></i>
                <span>Delux Hotel</span>
            </div>
            <ul class="nav-links">
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('rooms') }}">Rooms</a></li>
    <li><a href="{{ route('about') }}">About</a></li>
    <li><a href="{{ route('contact') }}">Contact</a></li>

</ul>
            <div class="nav-buttons">
                <button id="themeBtn">
                    <i class="fa-solid fa-moon"></i>
                </button>
                <button id="menuBtn">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </nav>
    </header>



    <section class="page-header">
        <div class="container">
            <h1>About Royal Stay Hotel</h1>
            <p>Luxury, comfort, and unforgettable hospitality.</p>
        </div>

    </section>

    

    <section class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-image">
                    <img src="pic/WhatsApp Image 2026-07-22 at 11.18.53 PM (1).jpeg" alt="Delux Hotel">
                </div>
                <div class="about-content">
                    <span class="section-tag">OUR STORY</span>
                    <h2>
                        Experience Luxury Like Never Before
                    </h2>
                    <p>
                        Royal Stay Hotel was established to provide guests
                        with a unique combination of luxury, comfort,
                        and exceptional service. Every room is carefully
                        designed to create an unforgettable experience.
                    </p>
                    <p>
                        Whether you're traveling for business, vacation,
                        or a family getaway, our dedicated team ensures
                        every moment of your stay exceeds expectations.
                    </p>
                    <a href="rooms.html" class="btn">
                        Explore Our Rooms
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mission">
        <div class="container">
            <div class="mission-grid">
                <article class="mission-card">
                    <i class="fa-solid fa-bullseye"></i>
                    <h3>Our Mission</h3>
                    <p>
                        Deliver world-class hospitality with comfort,
                        elegance, and personalized service.
                    </p>
                </article>
                <article class="mission-card">
                    <i class="fa-solid fa-eye"></i>
                    <h3>Our Vision</h3>
                    <p>
                        Become one of the world's most trusted luxury
                        hotel brands.
                    </p>
                </article>
                <article class="mission-card">
                    <i class="fa-solid fa-heart"></i>
                    <h3>Our Values</h3>
                    <p>
                        Respect, excellence, quality, honesty,
                        and guest satisfaction.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="why-us">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Royal Stay?</h2>
                <p>
                    Everything you need for an unforgettable stay.
                </p>
            </div>
            <div class="features-grid">
                <div class="feature-box">
                    <i class="fa-solid fa-star"></i>
                    <h3>5-Star Luxury</h3>
                    <p>Premium rooms with elegant interiors.</p>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-wifi"></i>
                    <h3>Free Wi-Fi</h3>
                    <p>High-speed internet in every room.</p>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-utensils"></i>
                    <h3>Restaurant</h3>
                    <p>International cuisine prepared by expert chefs.</p>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-person-swimming"></i>
                    <h3>Swimming Pool</h3>
                    <p>Luxury indoor and outdoor pools.</p>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-spa"></i>
                    <h3>Spa & Wellness</h3>
                    <p>Relax with our premium spa services.</p>
                </div>
                <div class="feature-box">
                    <i class="fa-solid fa-bell-concierge"></i>
                    <h3>24/7 Service</h3>
                    <p>Professional staff available around the clock.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Ready for Your Next Luxury Stay?</h2>
            <p>
                Book today and enjoy premium comfort,
                outstanding service, and unforgettable memories.
            </p>
            <a href="rooms.html" class="btn">Book Your Stay</a>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>
                    © 2026 Royal Stay Hotel.
                    All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>
   <script src="{{ asset('JS/darkmode.js') }}"></script>
    </body>
</html>