@extends('layouts.master')

@section('title', 'Edit Room Type')

@section('content')
<div class="container">

    <h2 class="mb-4">Edit Room Type</h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{session('success')}}
    </div>
    @endif

    <form action="{{ url('/admin/room-types/update/' . $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Room Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $room->name) }}" required>
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Room Type <span class="text-danger">*</span></label>
            <select class="form-select" name="type" id="type">
                <option value="">--Select--</option>
                @foreach($roomTypes as $type)
                    <option value="{{ $type->type }}" {{ $room->type == $type->type ? 'selected' : '' }}>{{ $type->type }}</option>
                @endforeach
                <option value="__new__" style="background-color:#0D6EFD;color:#ffffff">+ Add new</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price per Night <span class="text-danger">*</span></label>
            <input type="number" name="price_per_night" class="form-control" step="0.01" value="{{ old('price_per_night', $room->price_per_night) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Occupancy Limit <span class="text-danger">*</span></label>
            <input type="number" name="occupancy_limit" class="form-control" value="{{ old('occupancy_limit', $room->occupancy_limit) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Inventory (No. of Rooms) <span class="text-danger">*</span></label>
            <input type="number" name="inventory" class="form-control" value="{{ old('inventory', $room->inventory) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Amenities <span class="text-danger">*</span></label>
            <select name="amenities[]" id="amenities" class="form-control" multiple>
                @foreach($roomAmenities as $amenity)
                    <option value="{{ $amenity }}" {{ in_array($amenity, $room->amenities ?? []) ? 'selected' : '' }}>
                        {{ $amenity }}
                    </option>
                @endforeach
                <option value="__neww__" style="background-color:#0D6EFD;color:#fff">+ Add new</option>
            </select>
            <small class="form-text text-muted">Hold CTRL (Windows) or CMD (Mac) to select multiple</small>
        </div> 

        <div class="mb-3">
            <label class="form-label">Images <span class="text-danger">*</span></label>
            <input type="file" name="images[]" class="form-control" multiple>
            @if(!empty($room->images))
                <div class="mt-2">
                    <p>Existing Images:</p>
                    @foreach($room->images as $img)
                        <img src="{{ asset('storage/' . $img) }}" width="100" class="me-2 mb-2" style="border:1px solid #ccc;padding:2px;">
                    @endforeach
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Room Type</button>
        <a href="/admin/room-types/list" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
// Same "Add new" logic as in create
document.getElementById('type').addEventListener('change', function () {
    if (this.value === '__new__') {
        let newType = prompt("Enter new room type:");
        if (newType) {
            let exists = Array.from(this.options).some(opt => opt.value.toLowerCase() === newType.toLowerCase());
            if (!exists) {
                let newOption = new Option(newType, newType, true, true);
                this.add(newOption, this.options[this.options.length - 1]);
            } else {
                alert("This room type already exists!");
                this.value = newType;
            }
        } else {
            this.value = ""; 
        }
    }
});
document.getElementById('amenities').addEventListener('change', function (e) {
    if ([...this.selectedOptions].some(opt => opt.value === '__neww__')) {
        let newAmenity = prompt("Enter new amenity:");
        if (newAmenity) {
            // Check if already exists (case insensitive)
            let exists = Array.from(this.options).some(
                opt => opt.value.toLowerCase() === newAmenity.toLowerCase()
            );

            if (!exists) {
                let newOption = new Option(newAmenity, newAmenity, true, true);
                this.add(newOption, this.options[this.options.length - 1]); // before "+ Add new"
            } else {
                alert("This amenity already exists!");
                // auto-select the existing one
                [...this.options].forEach(opt => {
                    if (opt.value.toLowerCase() === newAmenity.toLowerCase()) {
                        opt.selected = true;
                    }
                });
            }
        }

        // Always unselect the "+ Add new" option so it doesn’t get submitted
        [...this.options].forEach(opt => {
            if (opt.value === '__new__') opt.selected = false;
        });
    }
});
</script>

@endsection
