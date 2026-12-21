@extends('layouts.app')

@section('content')
<div class="container py-4 text-center">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('home.admin') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('package.create') }}" class="btn btn-primary">
            Buat Paket
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th>Fasilitas</th>
                            <th>Itinerary</th>
                            <th>Gambar</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($packages as $pkg)
                            <tr>
                                <td>{{ $pkg->name }}</td>
                                <td class="text-nowrap">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                                <td>{{ $pkg->duration }}</td>
                                <td>{{ $pkg->facilities }}</td>
                                <td>{{ $pkg->itinerary }}</td>
                                <td>
                                    @if ($pkg->image)
                                        <img
                                            src="{{ asset('storage/' . $pkg->image) }}"
                                            alt="{{ $pkg->name }}"
                                            class="img-thumbnail"
                                            style="width: 120px;"
                                        >
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('package.edit', $pkg->id) }}" class="btn btn-sm btn-warning">
                                        EDIT
                                    </a>

                                    <form action="{{ route('package.destroy', $pkg->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus paket ini?')"
                                        >
                                            HAPUS
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data paket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection