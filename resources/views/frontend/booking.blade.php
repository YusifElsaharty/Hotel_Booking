<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Room - Delux Hotel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="font-family: Poppins, sans-serif; background: #f4f4f4; padding: 40px;">
    <div style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color: #333;">Complete Your Booking</h2>

        @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('book.room') }}" method="POST">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id ?? request('room_id') }}">

            @if($room)
                <div style="margin-bottom: 15px; padding: 15px; background: #f9f9f9; border-radius: 4px;">
                    <h3>{{ $room->name }}</h3>
                    <p style="color: #cda34f; font-weight: bold;">${{ $room->price }} / night</p>
                    <p style="color: #666; font-size: 0.9rem;">Capacity: {{ $room->capacity }}   Guests</p>
                </div>
            @endif

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Check-In Date</label>
                <input type="date" name="start_date" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Check-Out Date</label>
                <input type="date" name="end_date" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px;">Number of Guests</label>
                <input type="number" name="number_guests" min="1" max="10" value="1" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <button type="submit" style="width: 100%; background: #cda34f; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">Confirm Booking</button>
        </form>
        
        <br>
        <a href="{{ route('rooms') }}" style="color: #666; text-decoration: none;">&larr; Back to Rooms</a>
    </div>
</body>
</html>