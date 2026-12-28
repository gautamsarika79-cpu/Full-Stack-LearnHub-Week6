@extends('layout')

@section('title', 'Add Course | LearnHub')

@section('head')
    @if ($success)
        <meta http-equiv="refresh" content="2;url=index.php">
    @endif
@endsection

@section('content')

<div class="container section-spacing">

    @if ($success)

        <h2>Course Added Successfully!</h2>

        <p>Your new course has been saved to the database.</p>

        <p>Redirecting to LearnHub homepage...</p>

        <a href="index.php" class="btn btn-primary">
            Go to Homepage
        </a>

    @else

        <h2>Add New Course</h2>

        @if ($message !== '')
            <p class="error">
                {{ $message }}
            </p>
        @endif

        <form method="POST" action="create.php">

            <p>
                <label for="CourseTitle">Course Title</label><br>

                <input
                    type="text"
                    id="CourseTitle"
                    name="CourseTitle"
                    value="{{ $old['CourseTitle'] }}"
                    required>
            </p>

            <p>
                <label for="Description">Description</label><br>

                <textarea
                    id="Description"
                    name="Description"
                    required>{{ $old['Description'] }}</textarea>
            </p>

            <p>
                <label for="DurationWeeks">Duration (Weeks)</label><br>

                <input
                    type="number"
                    id="DurationWeeks"
                    name="DurationWeeks"
                    min="1"
                    value="{{ $old['DurationWeeks'] }}"
                    required>
            </p>

            <p>
                <label for="LevelID">Course Level</label><br>

                <select id="LevelID" name="LevelID" required>

                    <option value="">Select Level</option>

                    @foreach ($levels as $level)

                        <option
                            value="{{ $level['LevelID'] }}"
                            @if ((string)$old['LevelID'] === (string)$level['LevelID'])
                                selected
                            @endif>

                            {{ $level['LevelName'] }}

                        </option>

                    @endforeach

                </select>
            </p>

            <button type="submit" class="btn btn-primary">
                Save Course
            </button>

            <a href="index.php" class="btn btn-outline">
                Cancel
            </a>

        </form>

    @endif

</div>

@endsection