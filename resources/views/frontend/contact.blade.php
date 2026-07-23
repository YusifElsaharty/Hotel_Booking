<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact Us | Delux Hotel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/contact.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/media.css') }}">
    </head>
    <body>
        <header>
            <nav class="navbar">
                <div class="logo">
                    <i class="fa-solid fa-hotel"></i>
                    <span>Royal Stay</span>
                </div>
                <ul class="nav-links">
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('rooms') }}">Rooms</a></li>
    <li><a href="{{ route('about') }}">About</a></li>
    <li><a href="{{ route('contact') }}" class="active">Contact</a></li>
    <li><a href="{{ route('front.admin') }}">Admin</a></li>
</ul>
                <div class="nav-buttons">
                    <button id="themeBtn">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                </div>
            </nav>
        </header>

       
        <section class="page-header">
            <div class="container">
                <h1>Contact Us</h1>
                <p>We'd love to hear from you.</p>
            </div>
        </section>

       
        <section class="contact-section">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h2>Get in Touch</h2>
                        <div class="info-box">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <h3>Address</h3>
                                <p>123 Royal Street, Cairo, Egypt</p>
                            </div>
                        </div>
                        <div class="info-box">
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <h3>Phone</h3>
                                <p>+20 100 123 4567</p>
                            </div>
                        </div>
                        <div class="info-box">
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <h3>Email</h3>
                                <p>info@royalstayhotel.com</p>
                            </div>
                        </div>
                        <div class="info-box">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <h3>Working Hours</h3>
                                <p>24 Hours / 7 Days</p>
                            </div>
                        </div>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-x-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="contact-form">
                        <h2>Send a Message</h2>
                        <form id="contactForm">
                            <input type="text" id="name" placeholder="Full Name" required>
                            <input type="email" id="email" placeholder="Email Address" required>                                 
                            <input type="text" id="subject" placeholder="Subject" required>
                            <textarea id="message" rows="6" placeholder="Your Message" required></textarea>
                            <button class="btn" type="submit">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

       
        <section class="location">
            <div class="container">
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps?q=Cairo,Egypt&output=embed" loading="lazy">
                    </iframe>
                </div>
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
        <script src="{{ asset('JS/contact.js') }}"></script>
    </body>
</html>