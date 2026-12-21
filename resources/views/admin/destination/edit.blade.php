@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('destination.update', $destination->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex flex-column gap-4">
                    <div class="form-floating">
                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Name"
                            value="{{ old('name', $destination->name) }}"
                        >
                        <label for="name">Name</label>
                        @error('name')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <input
                            id="region"
                            type="text"
                            name="region"
                            class="form-control"
                            placeholder="Region"
                            value="{{ old('region', $destination->region) }}"
                        >
                        <label for="region">Region</label>
                        @error('region')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <textarea
                            id="description"
                            name="description"
                            class="form-control"
                            placeholder="Description"
                        >{{ old('description', $destination->description) }}</textarea>
                        <label for="description">Description</label>
                        @error('description')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="image">Old image</label>
                        @if ($destination->image)
                            <div>
                                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" width="150">
                            </div>
                        @endif
                        <input id="image" type="file" name="image" class="form-control">
                        @error('image')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        @php($activeStatus = (string) old('is_active', (int) $destination->is_active))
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
                <a href="{{ route('destination.index') }}" class="btn btn-secondary mt-3"><span>←</span> Kembali</a>
            </form>
        </div>
    </div>
</div>

@endsection