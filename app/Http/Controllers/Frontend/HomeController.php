<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\RoomType;

class HomeController extends Controller
{
    public function index(){
        return view('web.home');
    }

    /* public function rooms(){
        $rooms = RoomType::paginate(9); // 9 per page
        return view('web.rooms', compact('rooms'));
    } */

    public function roomDetails($id){
        $room = RoomType::findOrFail($id); // find single room
        return view('web.room_details', compact('room'));
    }

    public function rooms(Request $request){
        $query = RoomType::query();

        if ($request->filled(['check_in', 'check_out', 'guests', 'rooms'])) {
            $checkIn = $request->check_in;
            $checkOut = $request->check_out;
            $guests = (int) $request->guests;
            $roomsRequested = (int) $request->rooms;

            $query->where('occupancy_limit', '>=', $guests)
                ->where('inventory', '>=', $roomsRequested)
                ->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                    $q->where(function ($sub) use ($checkIn, $checkOut) {
                        $sub->whereBetween('check_in', [$checkIn, $checkOut])
                            ->orWhereBetween('check_out', [$checkIn, $checkOut])
                            ->orWhere(function ($s) use ($checkIn, $checkOut) {
                                $s->where('check_in', '<=', $checkIn)
                                    ->where('check_out', '>=', $checkOut);
                            });
                    })->where('status', '!=', 'cancelled');
                });
        }

        // Preserve filters across pagination
        $rooms = $query->paginate(6)->appends($request->all());

        return view('web.rooms', compact('rooms'));
    }

}
