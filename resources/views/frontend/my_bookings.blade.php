<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - Delux Hotel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="font-family: Poppins, sans-serif; background: #f4f4f4; padding: 40px;">
    <div style="max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color: #333;">My Bookings</h2>
        
        @if($bookings->isEmpty())
            <p style="color: #666;">You have no bookings yet.</p>
        @else
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #333; color: white; text-align: left;">
                        <th style="padding: 10px;">Room</th>
                        <th style="padding: 10px;">Check In</th>
                        <th style="padding: 10px;">Check Out</th>
                        <th style="padding: 10px;">Guests</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 10px;">{{ $booking->room->name ?? 'N/A' }}</td>
                            <td style="padding: 10px;">{{ $booking->start_date }}</td>
                            <td style="padding: 10px;">{{ $booking->end_date ?? 'N/A' }}</td>
                            <td style="padding: 10px;">{{ $booking->number_guests }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        
        <br>
        <a href="{{ route('home') }}" style="display: inline-block; margin-top: 20px; background: #cda34f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">Back to Home</a>
    </div>
</body>
</html>