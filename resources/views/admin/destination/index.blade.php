@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('home.admin') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('destination.create') }}" class="btn btn-primary">
            Buat Destinasi
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Region</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Gambar</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($destination as $dst)
                            <tr>
                                <td>{{ $dst->name }}</td>
                                <td>{{ $dst->region }}</td>
                                <td>{{ $dst->description }}</td>
                                <td>
                                    @if ($dst->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($dst->image)
                                        <img
                                            src="{{ asset('storage/' . $dst->image) }}"
                                            alt="{{ $dst->name }}"
                                            class="img-thumbnail"
                                            style="width: 120px;"
                                        >
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('destination.edit', $dst->id) }}" class="btn btn-sm btn-warning">
                                        EDIT
                                    </a>

                                    <form action="{{ route('destination.destroy', $dst->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            HAPUS
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data destinasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection