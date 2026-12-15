@extends('layout')

@section('content')
    <div class="auth">
        <h1>Log in</h1>
        <form method="POST" action="/login">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button>Log in</button>
        </form>
    </div>
    @if (app()->environment('local'))
    <div class="card" style="margin-top: 24px;">
        <br>editor@studio.example<br>password</p>
        <br>editor@second.example<br>password</p>
    </div>
@endif
@endsection
