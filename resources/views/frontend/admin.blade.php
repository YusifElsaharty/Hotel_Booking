<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Delux Hotel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="font-family: Poppins, sans-serif; background: #f4f4f4; padding: 40px;">
    <div style="max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color: #333;">Admin Dashboard</h2>
        
        <div style="display: flex; gap: 20px; margin-bottom: 30px;">
            <div style="flex: 1; background: #333; color: white; padding: 20px; border-radius: 6px; text-align: center;">
                <h3>Total Rooms</h3>
                <p style="font-size: 2rem; font-weight: bold;">{{ $roomsCount ?? 0 }}</p>
            </div>
            <div style="flex: 1; background: #cda34f; color: white; padding: 20px; border-radius: 6px; text-align: center;">
                <h3>Total Bookings</h3>
                <p style="font-size: 2rem; font-weight: bold;">{{ $bookingsCount ?? 0 }}</p>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.rooms') }}" style="background: #333; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none;">Manage Rooms</a>
            <a href="{{ route('admin.bookings') }}" style="background: #333; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none;">View Bookings</a>
            <a href="{{ route('home') }}" style="background: #666; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none; margin-left: auto;">Go to Website</a>
        </div>
    </div>
</body>
</html>