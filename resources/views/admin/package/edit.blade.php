@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100 mw-100">
    <div class="card w-100" style="max-width: 700px">
        <div class="card-body">
            <form method="POST" action="{{ route('package.update', $package) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex flex-column gap-4">
                    <div class="form-floating">
                        @php($selectedDestination = (string) old('destination_id', $package->destination_id))
                        <select id="destination_id" name="destination_id" class="form-select">
                            <option value="">Pilih Destinasi</option>
                            @foreach ($destinations as $destination)
                                <option value="{{ $destination->id }}" @selected($selectedDestination === (string) $destination->id)>
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                        <label for="destination_id">Destination</label>
                        @error('destination_id')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Name"
                            value="{{ old('name', $package->name) }}"
                        >
                        <label for="name">Name</label>
                        @error('name')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <input
                            id="slug"
                            type="text"
                            name="slug"
                            class="form-control"
                            placeholder="Slug (opsional)"
                            value="{{ old('slug', $package->slug) }}"
                        >
                        <label for="slug">Slug (opsional)</label>
                        @error('slug')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <input
                            id="price"
                            type="number"
                            name="price"
                            class="form-control"
                            placeholder="Price"
                            min="0"
                            value="{{ old('price', $package->price) }}"
                        >
                        <label for="price">Price</label>
                        @error('price')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <input
                            id="duration"
                            type="text"
                            name="duration"
                            class="form-control"
                            placeholder="Duration"
                            value="{{ old('duration', $package->duration) }}"
                        >
                        <label for="duration">Duration</label>
                        @error('duration')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <textarea
                            id="description"
                            name="description"
                            class="form-control"
                            placeholder="Description"
                        >{{ old('description', $package->description) }}</textarea>
                        <label for="description">Description</label>
                        @error('description')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <textarea
                            id="facilities"
                            name="facilities"
                            class="form-control"
                            placeholder="Facilities"
                        >{{ old('facilities', $package->facilities) }}</textarea>
                        <label for="facilities">Facilities</label>
                        @error('facilities')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <textarea
                            id="itinerary"
                            name="itinerary"
                            class="form-control"
                            placeholder="Itinerary"
                        >{{ old('itinerary', $package->itinerary) }}</textarea>
                        <label for="itinerary">Itinerary</label>
                        @error('itinerary')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="image">Image</label>
                        @if ($package->image)
                            <div>
                                <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}" width="150">
                            </div>
                        @endif
                        <input id="image" type="file" name="image" class="form-control">
                        @error('image')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        @php($activeStatus = (string) old('is_active', (int) $package->is_active))
                        <select id="is_active" name="is_active" class="form-select">
                            <option value="1" @selected($activeStatus === '1')>Aktif</option>
                            <option value="0" @selected($activeStatus === '0')>Nonaktif</option>
                        </select>
                        <label for="is_active">Status</label>
                        @error('is_active')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Update</button>
                <a href="{{ route('package.index') }}" class="btn btn-secondary mt-3"><span>←</span> Kembali</a>
            </form>
        </div>
    </div>
</div>

@endsection