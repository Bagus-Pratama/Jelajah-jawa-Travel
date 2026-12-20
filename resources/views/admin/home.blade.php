<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">LOGOUT</button>
</form>

<a href="{{ route('destination.index') }}">
    Lihat destinasi
</a>

<a href="{{ route('package.index') }}">Lihat paket</a>