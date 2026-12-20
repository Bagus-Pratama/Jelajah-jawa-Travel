<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">LOGOUT</button>
</form>

<a href="{{ route('destination.create') }}">
    Buat destinasi
</a>

@foreach ($destination as $dst)
    {{ $dst->name }}
    {{ $dst->region }}
    {{ $dst->description }}
    {{ $dst->is_acative }}
    <img src="{{ asset('storage/' . $dst->image) }}" width="120px">
    <a href="{{ route('destination.edit', $dst->id) }}">EDIT</a>

    <form action="{{ route('destination.destroy', $dst->id) }}" method="POST">
        @csrf
        <button type="submit">HAPUS</button>
    </form>
@endforeach