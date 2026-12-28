<article class="course-card">

    @if (!empty($course['ImagePath']))
        <img
            src="{{ $course['ImagePath'] }}"
            alt="{{ $course['ImageAlt'] ?? $course['CourseTitle'] }}">
    @endif

    <div class="card-content">

        <span class="course-category">
            {{ $course['LevelName'] ?? 'Uncategorized' }}
        </span>

        <h3>{{ $course['CourseTitle'] }}</h3>

        <p>{{ $course['Description'] ?? '' }}</p>

        <p>
            <strong>Duration:</strong>
            {{ formatDuration($course['DurationWeeks']) }}
        </p>

        @if ($isLoggedIn)

            <div class="course-actions">

                <a
                    href="edit.php?id={{ (int)$course['CourseID'] }}"
                    class="btn btn-primary">
                    Edit
                </a>

                <a
                    href="delete.php?id={{ (int)$course['CourseID'] }}"
                    class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to delete this course?');">
                    Delete
                </a>

            </div>

        @endif

    </div>

</article>