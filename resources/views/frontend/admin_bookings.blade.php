<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Bookings - Delux Hotel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="font-family: Poppins, sans-serif; background: #f4f4f4; padding: 40px;">
    <div style="max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color: #333;">All Bookings</h2>
        
        @if($bookings->isEmpty())
            <p style="color: #666;">No bookings found.</p>
        @else
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #333; color: white; text-align: left;">
                        <th style="padding: 10px;">User</th>
                        <th style="padding: 10px;">Room</th>
                        <th style="padding: 10px;">Check In</th>
                        <th style="padding: 10px;">Check Out</th>
                        <th style="padding: 10px;">Guests</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 10px;">{{ $booking->user->name ?? 'N/A' }}</td>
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
        <a href="{{ route('admin.dashboard') }}" style="background: #333; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;">Back to Dashboard</a>
    </div>
</body>
</html>