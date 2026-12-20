<table>
    @foreach ($destination as $dst)
        {{ $dst->name }}
        {{ $dst->region }}
        {{ $dst->description }}
        {{ $dst->is_active }}
        <img src="{{ asset('storage/' . $dst->image) }}" width="120px">
        <a href="{{ route('destination.edit', $dst->id) }}">EDIT</a>
    
        <form action="{{ route('destination.destroy', $dst->id) }}" method="POST">
            @csrf
            <button type="submit">HAPUS</button>
        </form>
    @endforeach
</table>

<a href="{{ route('destination.create') }}">
    Buat destinasi
</a>