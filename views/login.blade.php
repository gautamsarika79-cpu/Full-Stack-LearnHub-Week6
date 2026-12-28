@extends('layout')

@section('title', 'Login | LearnHub')

@section('content')

<div class="container section-spacing">

    <h1>Login to LearnHub</h1>

    @if ($error !== '')
        <p style="color: red;">
            {{ $error }}
        </p>
    @endif

    <form method="POST" action="login.php">

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="{{ $old['username'] }}"
            required>

        <label>Password</label>

        <input
            type="password"
            name="password"
            required>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>

@endsection