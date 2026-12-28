@extends('layout')

@section('title', 'Delete Course | LearnHub')

@section('head')
    @if ($success)
        <meta http-equiv="refresh" content="2;url=index.php">
    @endif
@endsection

@section('content')

<div class="container section-spacing">

    @if ($success)

        <h2>Course Deleted Successfully!</h2>

        <p>The course has been removed from the database.</p>

        <p>Redirecting to LearnHub homepage...</p>

        <a href="index.php" class="btn btn-primary">
            Go to Homepage
        </a>

    @else

        <h2>Delete Course</h2>

        <p>{{ $message }}</p>

        <a href="index.php" class="btn btn-primary">
            Return to Homepage
        </a>

    @endif

</div>

@endsection