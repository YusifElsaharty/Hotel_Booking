<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Room Details | Delux Hotel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/details.css') }}">
        <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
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
                    <li><a href="{{ route('contact') }}">Contact</a></li>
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
                <h1>Room Details</h1>
                <p>Experience luxury and comfort.</p>
            </div>
        </section>

        <section class="room-details-section">
            <div class="container">
                <div class="details-grid">
                    <div class="gallery">
                        <img id="mainImage" class="main-image" src="" alt="Room">
                        <div id="thumbnailGallery" class="thumbnail-gallery"></div>
                    </div>
                    <div id="roomInfo" class="room-info-panel">
                    </div>
                </div>
            </div>
        </section>

        <section class="related-rooms">
            <div class="container">
                <div class="section-header">
                    <h2>You May Also Like</h2>
                    <p>Similar luxury rooms.</p>
                </div>
                <div id="relatedRooms" class="rooms-grid"></div>
            </div>
        </section>

        <footer>
            <div class="container">
                <div class="footer-bottom">
                    <p>© 2026 Royal Stay Hotel.</p>
                </div>
            </div>
        </footer>
        
        <button id="scrollTopBtn"><i class="fa-solid fa-arrow-up"></i></button>

        <script src="{{ asset('js/data.js') }}"></script>
        <script src="{{ asset('js/app.js') }}"></script>
        <script src="{{ asset('js/fav.js') }}"></script>
        <script src="{{ asset('js/darkmode.js') }}"></script>
        <script src="{{ asset('js/details.js') }}"></script>
    </body>
</html>