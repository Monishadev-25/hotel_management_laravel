@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between">
        <h2>Room Types</h2>
        <a href="{{ url('admin/room-types/create') }}" class="btn btn-primary mb-3">Add New Room Type</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Room Name</th>
                <th>Type</th>
                <th>Price/Night</th>
                <th>Occupancy</th>
                <th>Inventory</th>
                <th>Amenities</th>
                <th>Images</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($roomTypes as $index => $room)
            <tr>
                <td>{{ $roomTypes->firstItem() + $index }}</td>
                <td>{{ $room->name }}</td>
                <td>{{ $room->type ?? '-' }}</td>
                <td>₹{{ number_format($room->price_per_night, 2) }}</td>
                <td>{{ $room->occupancy_limit }} Persons</td>
                <td>{{ $room->inventory }}</td>
                <td>
                    @if($room->amenities && is_array($room->amenities))
                        {{ implode(', ', $room->amenities) }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($room->images && count($room->images) > 0)
                        <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#imageModal{{ $room->id }}">
                            View Images
                        </a>
                    @else
                        No Images
                    @endif
                </td>
                <td>
                    <a href="/admin/room-types/edit/{{ $room->id }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteRoomType{{ $room->id }}">Delete</button>
                </td>
            </tr>

            <!-- Modal for Images -->
            <div class="modal fade" id="imageModal{{ $room->id }}" tabindex="-1" aria-labelledby="imageModalLabel{{ $room->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Images for {{ $room->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">

                        @php
                            $images = $room->images ?? [];
                        @endphp

                        @if(count($images) > 0)
                            <img id="roomImage{{ $room->id }}" 
                                src="{{ asset('storage/' . $images[0]) }}" 
                                class="img-fluid" 
                                style="max-height:500px; object-fit:contain;">

                            <!-- Counter -->
                            <div class="mt-2">
                                <span id="imageCounter{{ $room->id }}">1 / {{ count($images) }}</span>
                            </div>

                            <!-- Navigation -->
                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="prevImage({{ $room->id }}, {{ json_encode($images) }})">
                                ‹ Prev
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="nextImage({{ $room->id }}, {{ json_encode($images) }})">
                                Next ›
                            </button>
                        @else
                            <p>No Images</p>
                        @endif

                    </div>
                    </div>
                </div>
            </div>
            <!-- End Modal -->
            <!-- Delete modal -->
             <div class="modal fade" id="deleteRoomType{{ $room->id }}" tabindex="-1" aria-labelledby="deleteRoomTypeLabel{{ $room->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteRoomTypeLabel{{ $room->id }}">Confirm Delete</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete <strong>{{ $room->name }}</strong>?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                            <!-- Delete Form -->
                            <form action="{{ url('/admin/room-types/delete') }}/{{ $room->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End delete modal -->
            @empty
            <tr>
                <td colspan="9" class="text-center">No Room Types found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $roomTypes->links('pagination::bootstrap-5') }}
    </div>
    <script>
        let currentIndex = {};

        function showImage(roomId, images, index) {
            const imgElement = document.getElementById("roomImage" + roomId);
            const counterElement = document.getElementById("imageCounter" + roomId);

            if (!currentIndex[roomId]) currentIndex[roomId] = 0;

            // Wrap around
            if (index < 0) index = images.length - 1;
            if (index >= images.length) index = 0;

            currentIndex[roomId] = index;

            imgElement.src = "/storage/" + images[index];
            counterElement.innerText = (index + 1) + " / " + images.length;
        }

        function prevImage(roomId, images) {
            showImage(roomId, images, (currentIndex[roomId] || 0) - 1);
        }

        function nextImage(roomId, images) {
            showImage(roomId, images, (currentIndex[roomId] || 0) + 1);
        }
    </script>
</div>
@endsection