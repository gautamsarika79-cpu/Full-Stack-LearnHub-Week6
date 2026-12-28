@extends('layout')

@section('title', 'Register | LearnHub')

@section('content')

<div class="container section-spacing">

    <h1>Create Your LearnHub Account</h1>

    @if ($error !== '')
        <p style="color: red;">
            {{ $error }}
        </p>
    @endif

    <form method="POST" action="register.php">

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

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

@endsection