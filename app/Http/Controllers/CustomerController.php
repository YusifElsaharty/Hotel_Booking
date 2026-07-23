<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
      $rooms = Room::where('status', 'available')->get();

    
    $roomsCount = Room::count();
    $bookingCount = Booking::count();
    
    

    return view('frontend.home', compact('rooms', 'roomsCount', 'bookingCount'));
}



    public function rooms(Request $request)
{
    $query = Room::query();

    if ($request->filled('query')) {
        $query->where('name', 'LIKE', '%' . $request->input('query') . '%');
    }

    if ($request->filled('type') && $request->input('type') !== 'all') {
        $query->where('name', 'LIKE', '%' . $request->input('type') . '%');
    }

    $rooms = $query->get();

    return view('frontend.rooms', compact('rooms'));
}

    public function storeBooking(Request $request)
    {
        $request->validate([
            'room_id'       => 'required|exists:rooms,id',
            'start_date'    => 'required|date|after_or_equal:today',
            'end_date'      => 'required|date|after:start_date',
            'number_guests' => 'required|integer|min:1|max:10',
        ]);

        $isConflict = Booking::where('room_id', $request->room_id)
            ->where(function ($query) use ($request) {
                $query->where('start_date', '<', $request->end_date)
                      ->where('end_date', '>', $request->start_date);
            })
            ->exists();

        if ($isConflict) {
            return back()->with('error', 'this is Room not Avilable ');
        }

        Booking::create([
            'user_id'       => Auth::id(),
            'room_id'       => $request->room_id,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'number_guests' => $request->number_guests,
        ]);

        return redirect()->route('my.bookings')
            ->with('success', 'Done');
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('room')
            ->get();

        return view('frontend.my_bookings', compact('bookings'));
    }

    public function searchRooms(Request $request)
    {
        $search = $request->input('query');
        $rooms = Room::where('name', 'LIKE', "%{$search}%")->get();

        return view('frontend.rooms', compact('rooms'));
    }

    public function showBooking(Request $request)
    {
        $room = null;
        if ($request->has('room_id')) {
            $room = Room::find($request->get('room_id'));
        }
        
        return view('frontend.booking', compact('room'));
    }
}