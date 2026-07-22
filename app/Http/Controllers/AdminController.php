<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;

class AdminController extends Controller
{
   
    public function rooms()
    {
        $rooms = Room::all(); 
        return view('frontend.admin_rooms', compact('rooms')); 
    }

public function dashboard()
{
    $roomsCount = Room::count();
    $bookingsCount = Booking::count();
    
    return view('frontend.admin', compact('roomsCount', 'bookingsCount'));
}
   
    public function bookings()
    {
        $bookings = Booking::with(['user', 'room'])->get();
        return view('frontend.admin_bookings', compact('bookings'));
    }

    public function storeRoom(Request $request)
    {
        
        $request->validate([
            'name'     => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'price'    => 'required|numeric|min:0',
            'status'   => 'required|in:available,maintenance' 
        ]);

        
        Room::create([
            'name'     => $request->name,
            'capacity' => $request->capacity,
            'price'    => $request->price,
            'status'   => $request->status,
        ]);

        return back()->with('success', 'Done');
    }



}