<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomTypeController extends Controller
{
    public function index(){
        $roomTypes = RoomType::paginate(10);
        return view('admin.room-types.list', compact('roomTypes'));
    }
    
    public function create()
    {
        $roomTypes = RoomType::select('type')->distinct()->get();
        $roomAmenities = $amenities = RoomType::pluck('amenities')
                        ->filter() // remove nulls
                        ->flatMap(fn ($item) => $item) // flatten arrays into one
                        ->unique()
                        ->values();
        return view('admin.room-types.create',compact('roomTypes', 'roomAmenities'));
    }

    /** Store new room type */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'type'            => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'occupancy_limit' => 'required|integer|min:1',
            'inventory'       => 'required|integer|min:1',
            'images.*'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'amenities'       => 'nullable|array',
            'amenities.*'     => 'string|max:255',
        ]);

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('room_types', 'public');
            }
        }

        $roomType = RoomType::create([
            'name'            => $validated['name'],
            'type'            => $validated['type'] ?? null,
            'description'     => $validated['description'] ?? null,
            'price_per_night' => $validated['price_per_night'],
            'occupancy_limit' => $validated['occupancy_limit'],
            'inventory'       => $validated['inventory'],
            'images'          => $imagePaths,
            'amenities'       => $validated['amenities'] ?? [],
        ]);

        return redirect('/admin/room-types/create')->with('success', 'Room Type created successfully!');
    }

    public function edit($id){
        $room = RoomType::find($id);
         $roomTypes = RoomType::select('type')->distinct()->get();
         $roomAmenities = $amenities = RoomType::pluck('amenities')
                        ->filter() // remove nulls
                        ->flatMap(fn ($item) => $item) // flatten arrays into one
                        ->unique()
                        ->values();
        return view('admin.room-types.edit',compact('room','roomTypes','roomAmenities'));
        //return redirect('/admin/room-types/list')->with('success', 'Room type updated successfully');
    }

    public function update(Request $request, $id){
        $room = RoomType::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'type'            => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'occupancy_limit' => 'required|integer|min:1',
            'inventory'       => 'required|integer|min:1',
            'images.*'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'amenities'       => 'nullable|array',
            'amenities.*'     => 'string|max:255',
        ]);

        // Handle new images
        $imagePaths = $room->images ?? []; // keep old ones
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('room_types', 'public');
            }
        }

        $room->update([
            'name'            => $validated['name'],
            'type'            => $validated['type'] ?? null,
            'description'     => $validated['description'] ?? null,
            'price_per_night' => $validated['price_per_night'],
            'occupancy_limit' => $validated['occupancy_limit'],
            'inventory'       => $validated['inventory'],
            'images'          => $imagePaths,
            'amenities'       => $validated['amenities'] ?? [],
        ]);

        return redirect('/admin/room-types/list')->with('success', 'Room Type updated successfully!');
    }

    public function delete($id){
        $roomType = RoomType::findOrFail($id);
        $roomType->delete(); // soft delete

        return redirect('/admin/room-types/list')
                         ->with('success', 'Room type deleted successfully');
    }

}
