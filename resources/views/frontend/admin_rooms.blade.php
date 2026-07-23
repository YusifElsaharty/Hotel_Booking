<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Rooms - Delux Hotel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="font-family: Poppins, sans-serif; background: #f4f4f4; padding: 40px;">
    <div style="max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color: #333;">Manage Rooms</h2>


        
        @if($rooms->isEmpty())
            <p style="color: #666;">No rooms available.</p>
        @else


            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #333; color: white; text-align: left;">
                        <th style="padding: 10px;">Name</th>
                        <th style="padding: 10px;">Capacity</th>
                        <th style="padding: 10px;">Price</th>
                        <th style="padding: 10px;">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($rooms as $room)
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 10px;">{{ $room->name }}</td>
                            <td style="padding: 10px;">{{ $room->capacity }}</td>
                            <td style="padding: 10px;">${{ $room->price }}</td>
                            <td style="padding: 10px;">{{ $room->status }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
            
        @endif
        
        <a href="{{ route('admin.dashboard') }}" style="background: #333; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;">Back to Dashboard</a>
    </div>
</body>
</html>