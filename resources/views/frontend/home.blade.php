<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Delux Hotel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <link rel="stylesheet" href="{{ asset('css/media.css') }}">
    </head>
    <body>
        
        <header>
            <nav class="navbar">
                <div class="logo">
                    <i class="fa-solid fa-hotel"></i>
                    <span>Delux Hotel</span>
                </div>
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}" class="active">Home</a></li>
                    <li><a href="{{ route('rooms') }}">Rooms</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                   @if(Auth::check() && Auth::user()->is_admin)
                    <li><a href="{{ route('front.admin') }}">Admin</a></li>
                   @endif
                </ul>
                <div class="nav-buttons">
                    <button id="themeBtn"><i class="fa-solid fa-moon"></i></button>
                    <a href="{{ route('rooms') }}" class="book-btn" style="text-decoration: none; padding: 8px 15px; background: #cda34f; color: white; border-radius: 4px; font-size: 0.9rem;">Book</a>
                    <button id="menuBtn"><i class="fa-solid fa-bars"></i></button>
                </div>
            </nav>
        </header>

        <section class="hero">
            <div class="slider">
                <div class="slide active"><img src="{{ asset('pic/WhatsApp Image 2026-07-22 at 11.18.46 PM.jpeg') }}" alt="Luxury Hotel"></div>
                <div class="slide"><img src="{{ asset('pic/WhatsApp Image 2026-07-22 at 11.18.52 PM (4).jpeg') }}" alt="Luxury Room"></div>
                <div class="slide"><img src="{{ asset('pic/WhatsApp Image 2026-07-22 at 11.18.52 PM.jpeg') }}" alt="Swimming Pool"></div>
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <span  style="align-items:center"  class="welcome ">Welcome to Delux Hotel</span>
                <h1>Luxury Hotel <br> For Your Dream Vacation</h1>
                <p>Experience world-class hospitality, elegant rooms, premium services, and unforgettable moments.</p>
                <div class="hero-buttons">
                    <a href="{{ route('rooms') }}" class="primary-btn">Explore Rooms</a>
                    <a href="#featured" class="secondary-btn">View Featured</a>
                </div>
            </div>
        </section>

        <div class="scroll-down">
            <i class="fa-solid fa-chevron-down"></i>
        </div>

        

        <section class="featured" id="featured">
            <div class="container">
                <div class="section-header">
                    <h2>Featured Rooms</h2>
                    <p>Discover our most popular rooms.</p>
                </div>
                <div class="rooms-grid" id="featuredRooms"></div>
            </div>
        </section>

        <section class="services">
            <div class="container">
                <div class="section-header">
                    <h2>Hotel Services</h2>
                    <p>Everything you need for a comfortable and luxurious stay.</p>
                </div>
                <div class="services-grid" id="servicesGrid"></div>
            </div>
        </section>

        <section class="testimonials">
            <div class="container">
                <div class="section-header">
                    <h2>Guest Reviews</h2>
                    <p>See what our guests say about their experience.</p>
                </div>
                <div class="testimonial-slider" id="testimonialContainer"></div>
            </div>
        </section>

        <section class="gallery">
            <div class="container">
                <div class="section-title">
                    <span>Gallery</span>
                    <h2>Explore Our Hotel</h2>
                </div>
                <div class="gallery-grid">
                    <img src="{{ asset('pic/dizayn-holla-gostinitcy-foto-02.jpg') }}" alt="Lobby">
                    <img src="{{ asset('pic/al-nour-restaurant-1.jpg') }}" alt="Restaurant">
                    <img src="{{ asset('pic/WhatsApp Image 2026-07-22 at 11.18.52 PM (3).jpeg') }}" alt="Pool">
                    <img src="{{ asset('pic/images (1).jpg') }}" alt="Suite">
                    <img src="{{ asset('pic/SPA-HAMMAN-1-865x1000.jpeg') }}" alt="Spa">
                    <img src="{{ asset('pic/images.jpg') }}" alt="Gym">
                </div>
            </div>
        </section>

        <section class="offer">
            <div class="offer-overlay"></div>
            <div class="container">
                <div class="offer-content">
                    <span>Limited Time Offer</span>
                    <h2>Summer Vacation Sale</h2>
                    <h1>20% OFF</h1>
                    <p>Book your stay today and enjoy luxury at an exclusive discounted price.</p>
                    <a href="{{ route('rooms') }}" class="primary-btn">Book Your Room</a>
                </div>
            </div>
        </section>

        <section class="countdown">
            <div class="container">
                <div class="section-title">
                    <span>Offer Ends In</span>
                    <h2>Don't Miss This Opportunity</h2>
                </div>
                <div class="countdown-box">
                    <div class="time-box"><h2 id="days">50</h2><span>Days</span></div>
                    <div class="time-box"><h2 id="hours">30</h2><span>Hours</span></div>
                    <div class="time-box"><h2 id="minutes">55</h2><span>Minutes</span></div>
                    <div class="time-box"><h2 id="seconds">44</h2><span>Seconds</span></div>
                </div>
            </div>
        </section>

        <section class="statistics">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h2 class="counter" data-target="120">{{ $roomsCount }}</h2>
                        <p>Luxury Rooms</p>
                    </div>
                    <div class="stat-card">
                        <h2 class="counter" data-target="6500">150</h2>
                        <p>Happy Guests</p>
                    </div>
                    <div class="stat-card">
                        <h2 class="counter" data-target="980">{{$bookingCount}}</h2>
                        <p>Bookings</p>
                    </div>
                    <div class="stat-card">
                        <h2 class="counter" data-target="35">12</h2>
                        <p>Awards</p>
                    </div>
                </div>
            </div>
        </section>

       

        <footer>
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-column">
                        <h3>Royal Stay</h3>
                        <p>Experience luxury, comfort, and unforgettable hospitality.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-x-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul class="nav-links" style="list-style: none; padding: 0;">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('rooms') }}">Rooms</a></li>
                            <li><a href="{{ route('about') }}">About</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Services</h3>
                        <ul>
                            <li>Luxury Rooms</li>
                            <li>Spa & Wellness</li>
                            <li>Swimming Pool</li>
                            <li>Restaurant</li>
                            <li>Airport Shuttle</li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Contact Us</h3>
                        <p><i class="fa-solid fa-location-dot"></i>Cairo, Egypt</p>
                        <p><i class="fa-solid fa-phone"></i>+20 100 123 4567</p>
                        <p><i class="fa-solid fa-envelope"></i>info@royalstay.com</p>
                    </div>
                </div>
                <hr>
                <div class="footer-bottom">
                    <p>© 2026 Royal Stay Hotel. All Rights Reserved.</p>
                </div>
            </div>
        </footer>

        <button id="scrollTopBtn"><i class="fa-solid fa-arrow-up"></i></button>

        <script src="{{ asset('js/app.js') }}"></script>
        <script src="{{ asset('js/slider.js') }}"></script>
        <script src="{{ asset('js/search.js') }}"></script>
        <script src="{{ asset('js/darkmode.js') }}"></script>
        <script src="{{ asset('js/fav.js') }}"></script>
        <script src="{{ asset('js/countdown.js') }}"></script>
        <script src="{{ asset('js/gallery.js') }}"></script>
    </body>
</html>