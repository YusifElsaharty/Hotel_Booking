<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms | Delux Hotel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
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

            <div class="auth-buttons">
                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; cursor: pointer; color: inherit; font-weight: 600;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn-register">Register</a>
                @endauth
            </div>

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
            <h1>Our Rooms</h1>
            <p>Choose from our collection of luxury rooms and suites.</p>
        </div>
    </section>

    <div class="container" style="margin-top: 30px;">
        <form action="{{ route('rooms.search') }}" method="GET" style="display: flex; gap: 10px; max-width: 600px; margin: 20px auto;">
            <input type="text" name="query" placeholder="Search for a room..." value="{{ request('query') }}" style="padding: 12px; flex: 1; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem;">
            <button type="submit" style="padding: 12px 25px; background: #cda34f; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Search</button>
        </form>
    </div>

    <section class="all-rooms">
        <div class="container">
            <div class="rooms-grid" id="roomsContainer">
                @foreach($rooms as $room)
                    <div class="room-card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 20px;">
                        <div class="room-image" style="height: 180px; overflow: hidden;">
                            <img src="{{ asset('pic/' . $room->name . '.jpeg') }}" alt="{{ $room->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        
                        <div class="room-info" style="padding: 20px;">
                            <h3 style="font-size: 1.25rem; margin-bottom: 10px; color: #333;">{{ $room->name }}</h3>
                            
                            <div class="price" style="color: #cda34f; font-size: 1.15rem; font-weight: bold; margin-bottom: 10px;">
                                <span>${{ $room->price }}</span><small style="font-size: 0.8rem; color: #666;">/night</small>
                            </div>
                            
                            <div class="room-details" style="margin-bottom: 15px; color: #666; font-size: 0.9rem;">
                                <span><i class="fa-solid fa-user-group"></i> {{ $room->capacity }} Guests</span>
                            </div>
                            
                            <a href="{{ route('booking', ['room_id' => $room->id]) }}" class="btn" style="display: block; text-align: center; width: 100%; background: #cda34f; color: white; padding: 10px; border-radius: 6px; text-decoration: none; font-weight: 600;">Book Now</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>© 2026 Royal Stay Hotel. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
    
    <button id="scrollTopBtn">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
</body>
</html>