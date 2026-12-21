@extends('layouts.app')


@section()
<div class="container">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email">
                    @error('email')
                        <div>{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password">
                    @error('password')
                        <div>{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</div>

@endsection