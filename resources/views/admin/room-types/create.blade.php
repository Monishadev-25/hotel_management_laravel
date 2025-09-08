@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    
    <h2 class="mb-4">Add Room Type</h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{session('success')}}
    </div>
    @endif

    <form action="{{ url('/admin/room-types/store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Room Name <span class="text-danger">*</span></label>  
            <input type="text" name="name" class="form-control" placeholder="Enter room name">
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Room Type <span class="text-danger">*</span></label>
            <select class="form-select" name="type" id="type">
                <option value="">--Select--</option>
                @foreach($roomTypes as $type)
                    <option value="{{$type->type}}">{{$type->type}}</option>
                @endforeach
                <option value="__new__" style="background-color:#0D6EFD;color:#ffffff">+ Add new</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="3" placeholder="Room description"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price per Night <span class="text-danger">*</span></label>
            <input type="number" name="price_per_night" class="form-control" step="0.01">
             @error('price_per_night')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Occupancy Limit <span class="text-danger">*</span></label>
            <input type="number" name="occupancy_limit" class="form-control">
             @error('occupancy_limit')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Inventory (No. of Rooms) <span class="text-danger">*</span></label>
            <input type="number" name="inventory" class="form-control">
             @error('inventory')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Amenities <span class="text-danger">*</span></label>
            <select name="amenities[]" id="amenities" class="form-control" multiple>


            
                @foreach($roomAmenities as $amenity)
                    <option value="{{ $amenity }}">{{ $amenity }}</option>
                @endforeach
                <option value="__new__" style="background-color:#0D6EFD;color:#fff">+ Add new</option>
            </select>
            <small class="form-text text-muted">Hold CTRL (Windows) or CMD (Mac) to select multiple</small>
        </div> 

        <div class="mb-3">
            <label class="form-label">Images <span class="text-danger">*</span></label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>

        <button type="submit" class="btn btn-primary">Save Room Type</button>
        <a href="/admin/room-types/list" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<script>
document.getElementById('type').addEventListener('change', function () {
    if (this.value === '__new__') {
        let newType = prompt("Enter new room type:");
        if (newType) {
            // Check if already exists
            let exists = Array.from(this.options).some(opt => opt.value.toLowerCase() === newType.toLowerCase());
            
            if (!exists) {
                let newOption = new Option(newType, newType, true, true);
                this.add(newOption, this.options[this.options.length - 1]); // add before "+ Add new"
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
