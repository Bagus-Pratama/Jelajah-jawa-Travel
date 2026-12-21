@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('destination.store') }}" enctype="multipart/form-data" >
                @csrf

                <div class="d-flex flex-column gap-4">
                    <div class="form-floating">
                        <input id="name" type="text" name="name" class="form-control" placeholder="Name">
                        <label for="name">Name</label>
                        @error('name')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <input id="region" type="text" name="region" class="form-control" placeholder="Region">
                        <label for="region">Region</label>
                        @error('region')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <textarea id="description" name="description" class="form-control" placeholder="Description"></textarea>
                        <label for="description">Description</label>
                        @error('description')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="image">Image</label>
                        <input id="image" type="file" name="image" class="form-control">
                        @error('image')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating">
                        <select id="is_active" name="is_active" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                        <label for="is_active">Status</label>
                        @error('is_active')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                <a href="{{ route('destination.index') }}" class="btn btn-secondary mt-3"><span>←</span> Kembali</a>
            </form>
        </div>
    </div>
</div>

@endsection