<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\RoomType;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(RoomType $room)
    {
        return view('web.booking-form', compact('room'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'check_in'     => 'required|date|after_or_equal:today',
            'check_out'    => 'required|date|after:check_in',
            'guests'       => 'required|integer|min:1',
            'rooms'        => 'required|integer|min:1',
        ]);

        $room = RoomType::findOrFail($request->room_type_id);

        $nights = (new \Carbon\Carbon($request->check_in))
                    ->diffInDays(new \Carbon\Carbon($request->check_out));

        $total = $nights * $room->price_per_night * $request->rooms;
        Booking::create([
            'user_id' => $request->user()->id,
            'room_type_id' => $room->id,
            'check_in'     => $request->check_in,
            'check_out'    => $request->check_out,
            'guests'       => $request->guests,
            'rooms'        => $request->rooms,
            'total_price'  => $total,
            'status'       => 'pending',
        ]);

        return redirect('/account')
                         ->with('success', 'Booking created successfully!');
    }

    public function account(Request $request)
    {
        $bookings = $request->user()->bookings()->with('roomType')->get();
        return view('web.account', compact('bookings'));
    }


}
