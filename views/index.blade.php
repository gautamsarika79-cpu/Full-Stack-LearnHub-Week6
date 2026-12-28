@extends('layout')

@section('title', 'LearnHub | Student Learning Platform')

@section('content')

<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-container">

        <div class="hero-content">
            <span class="eyebrow">YOUR LEARNING JOURNEY STARTS HERE</span>

            <h2>
                Discover Knowledge.
                <br>
                Build Your <span>Future.</span>
            </h2>

            <p>
                Explore quality educational resources, online courses,
                tutorials and study materials designed to help you
                achieve academic success.
            </p>

            <div class="hero-buttons">
                <a href="#courses" class="btn btn-primary">Explore Courses →</a>
                <a href="#resources" class="btn btn-outline">Browse Resources</a>
            </div>
        </div>

        <figure class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=900"
                alt="Books arranged in a university library">

            <figcaption>Knowledge is the foundation of success.</figcaption>
        </figure>

    </div>
</section>


<!-- MAIN LAYOUT -->
<div class="container main-layout">

    <main>

        <!-- INTRODUCTION -->
        <section class="intro section-spacing">

            <span class="section-label">WELCOME TO LEARNHUB</span>

            <h2>Everything You Need to Learn in One Place</h2>

            <p>
                LearnHub is a student-focused educational platform
                providing easy access to academic resources,
                learning materials and multimedia tutorials.
                Our goal is to make learning accessible,
                organized and enjoyable for everyone.
            </p>

        </section>


        <!-- DATABASE COURSE MANAGEMENT -->
        <section class="section-spacing" id="course-management">

            <div class="section-heading">

                <div>
                    <span class="section-label">DATABASE MANAGEMENT</span>
                    <h2>Manage Courses</h2>
                </div>

                @if ($isLoggedIn)

                    <a href="create.php" class="btn btn-primary">
                        + Add New Course
                    </a>

                @else

                    <a href="login.php" class="btn btn-primary">
                        Login to Manage Courses
                    </a>

                @endif

            </div>


            <!-- SEARCH AND FILTER FORM -->
            <form method="GET" action="index.php">

                <p>
                    <label for="search">Search Courses</label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        placeholder="Search by title or description"
                        value="{{ $search }}">
                </p>

                <p>
                    <label for="level">Filter by Level</label>

                    <select name="level" id="level">

                        <option value="0">All Levels</option>

                        @foreach ($levels as $level)

                            <option
                                value="{{ $level['LevelID'] }}"
                                @if ($levelFilter === (int)$level['LevelID'])
                                    selected
                                @endif>

                                {{ $level['LevelName'] }}

                            </option>

                        @endforeach

                    </select>
                </p>

                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="index.php" class="btn btn-outline">
                    Clear Filters
                </a>

            </form>


            <!-- TOTAL MATCHING COURSES -->
            <p>
                Total matching courses: {{ $totalCourses }}
            </p>


            @if ($databaseError)

                <div class="resource-card">
                    <p>{{ $databaseError }}</p>
                </div>

            @else

                <!-- DATABASE COURSE LIST -->
                <div class="course-grid">

                    @forelse ($dbCourses as $course)

                        @include('partials.course-card', [
                            'course' => $course
                        ])

                    @empty

                        <div class="resource-card">

                            <h3>
                                @if ($search !== '' || $levelFilter > 0)
                                    No resources match your search.
                                @else
                                    No courses found.
                                @endif
                            </h3>

                            <p>
                                Try changing your search or filter.
                            </p>

                        </div>

                    @endforelse

                </div>


                <!-- PAGINATION -->
                @if ($totalPages > 1)

                    <div class="section-spacing">

                        @if ($currentPage > 1)

                            <a
                                href="index.php?{{ http_build_query(['search' => $search, 'level' => $levelFilter, 'page' => $currentPage - 1]) }}"
                                class="btn btn-outline">
                                Previous
                            </a>

                        @endif


                        @for ($page = 1; $page <= $totalPages; $page++)

                            <a
                                href="index.php?{{ http_build_query(['search' => $search, 'level' => $levelFilter, 'page' => $page]) }}"
                                class="btn {{ $page === $currentPage ? 'btn-primary' : 'btn-outline' }}">

                                {{ $page }}

                            </a>

                        @endfor


                        @if ($currentPage < $totalPages)

                            <a
                                href="index.php?{{ http_build_query(['search' => $search, 'level' => $levelFilter, 'page' => $currentPage + 1]) }}"
                                class="btn btn-outline">
                                Next
                            </a>

                        @endif

                    </div>

                @endif

            @endif

        </section>


        <!-- FEATURED COURSES -->
        <section class="section-spacing" id="courses">

            <div class="section-heading">

                <div>
                    <span class="section-label">EXPLORE AND LEARN</span>
                    <h2>Popular Courses</h2>
                </div>

                <a href="#resources" class="text-link">
                    Explore resources →
                </a>

            </div>

            <div class="course-grid">

                @foreach ($featuredCourses as $course)

                    <article class="course-card">

                        <img
                            src="{{ $course['image'] }}"
                            alt="{{ $course['alt'] }}">

                        <div class="card-content">

                            <span class="course-category">
                                {{ $course['category']['Level'] }}
                            </span>

                            <h3>{{ $course['title'] }}</h3>

                            <p>{{ $course['description'] }}</p>

                            <p>
                                <strong>Duration:</strong>
                                {{ formatDuration($course['category']['Length']) }}
                            </p>

                            <a href="#resources">Explore course →</a>

                        </div>

                    </article>

                @endforeach

            </div>

        </section>


        <!-- BEGINNER COURSES -->
        <section class="section-spacing">

            <div class="section-heading">

                <div>
                    <span class="section-label">START YOUR JOURNEY</span>
                    <h2>Beginner Courses</h2>
                </div>

            </div>

            <div class="course-grid">

                @forelse ($beginnerCourses as $course)

                    <article class="course-card">

                        <img
                            src="{{ $course['image'] }}"
                            alt="{{ $course['alt'] }}">

                        <div class="card-content">

                            <span class="course-category">
                                {{ $course['category']['Level'] }}
                            </span>

                            <h3>{{ $course['title'] }}</h3>

                            <p>{{ $course['description'] }}</p>

                            <p>
                                <strong>Duration:</strong>
                                {{ formatDuration($course['category']['Length']) }}
                            </p>

                            <a href="#resources">Explore course →</a>

                        </div>

                    </article>

                @empty

                    <p>No beginner courses available.</p>

                @endforelse

            </div>

        </section>


        <!-- COURSE SUMMARIES -->
        <section class="section-spacing">

            <div class="section-heading">

                <div>
                    <span class="section-label">COURSE INFORMATION</span>
                    <h2>Course at a Glance</h2>
                </div>

            </div>

            <div class="resource-card">

                <ul>

                    @forelse ($courseSummaries as $summary)

                        <li>{{ $summary }}</li>

                    @empty

                        <li>No course summaries available.</li>

                    @endforelse

                </ul>

            </div>

        </section>


        <!-- TOTAL STUDY TIME -->
        <section class="section-spacing">

            <div class="resource-card">

                <span class="section-label">TOTAL LEARNING TIME</span>

                <h2>
                    Total Study Time:
                    {{ formatDuration($totalWeeks) }}
                </h2>

                <p>
                    This is the combined duration of all
                    {{ count($featuredCourses) }} featured courses.
                </p>

            </div>

        </section>


        <!-- LEARNING RESOURCES -->
        <section class="section-spacing" id="resources">

            <div class="section-heading">

                <div>
                    <span class="section-label">STUDY SMARTER</span>
                    <h2>Learning Resources</h2>
                </div>

            </div>

            <div class="resource-grid">

                <article class="resource-card">

                    <div class="resource-icon">💻</div>

                    <h3>Web Development Starter Pack</h3>

                    <p>
                        Begin your web development journey
                        with these essential learning materials.
                    </p>

                    <ul>
                        <li>HTML5 fundamentals</li>
                        <li>CSS Flexbox and Grid</li>
                        <li>Responsive web design</li>
                        <li>Website development exercises</li>
                    </ul>

                    <a
                        href="https://developer.mozilla.org/en-US/docs/Learn"
                        target="_blank"
                        rel="noopener">
                        Start learning →
                    </a>

                </article>


                <article class="resource-card">

                    <div class="resource-icon">📖</div>

                    <h3>Lecture Notes</h3>

                    <p>Helpful references for your studies.</p>

                    <ul>

                        <li>
                            <a
                                href="https://www.w3schools.com/html/"
                                target="_blank"
                                rel="noopener">
                                HTML Tutorials
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://www.w3schools.com/css/"
                                target="_blank"
                                rel="noopener">
                                CSS Tutorials
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://developer.mozilla.org/"
                                target="_blank"
                                rel="noopener">
                                MDN Documentation
                            </a>
                        </li>

                    </ul>

                </article>


                <article class="resource-card">

                    <div class="resource-icon">✍️</div>

                    <h3>Practice Platforms</h3>

                    <p>
                        Improve your skills with practical exercises.
                    </p>

                    <ol>

                        <li>
                            <a
                                href="https://codepen.io/"
                                target="_blank"
                                rel="noopener">
                                CodePen
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://flexboxfroggy.com/"
                                target="_blank"
                                rel="noopener">
                                Flexbox Froggy
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://cssgridgarden.com/"
                                target="_blank"
                                rel="noopener">
                                Grid Garden
                            </a>
                        </li>

                    </ol>

                </article>

            </div>

        </section>


        <!-- STUDY TIPS -->
        <section class="study-banner section-spacing">

            <div>

                <span class="section-label">STUDENT SUCCESS</span>

                <h2>Small Steps, Big Achievements</h2>

                <p>
                    Consistent learning and regular practice
                    are the keys to academic success.
                </p>

            </div>

            <div class="study-tip">
                <span>🎯</span>
                <h3>Set Goals</h3>
                <p>Create achievable daily learning targets.</p>
            </div>

            <div class="study-tip">
                <span>📅</span>
                <h3>Stay Organized</h3>
                <p>Manage your study time effectively.</p>
            </div>

            <div class="study-tip">
                <span>💡</span>
                <h3>Keep Practicing</h3>
                <p>Practice regularly to strengthen your skills.</p>
            </div>

        </section>


        <!-- MULTIMEDIA -->
        <section class="section-spacing" id="media">

            <div class="section-heading">

                <div>
                    <span class="section-label">WATCH AND LISTEN</span>
                    <h2>Multimedia Learning</h2>
                </div>

            </div>

            <div class="media-grid">

                <article class="media-card">

                    <div class="media-heading">

                        <span>🎬</span>

                        <div>
                            <h3>Effective Study Techniques</h3>

                            <p>
                                Learn how to remember information better.
                            </p>
                        </div>

                    </div>

                    <video
                        controls
                        preload="metadata"
                        playsinline
                        width="100%">

                        <source
                            src="https://sites.dartmouth.edu/teachingsciencefellows/files/2020/09/TSF-Study-Tips-Videos-Retrieval.mp4"
                            type="video/mp4">

                        Your browser does not support HTML5 video.

                    </video>

                    <p class="media-caption">
                        Learn about retrieval practice and self-testing
                        to improve your learning.
                    </p>

                    <p>
                        <a
                            href="https://sites.dartmouth.edu/teachingsciencefellows/files/2020/09/TSF-Study-Tips-Videos-Retrieval.mp4"
                            target="_blank"
                            rel="noopener">
                            Open video directly →
                        </a>
                    </p>

                </article>


                <article class="media-card">

                    <div class="media-heading">

                        <span>🎧</span>

                        <div>
                            <h3>Study Motivation</h3>

                            <p>
                                Positive background music for study sessions.
                            </p>
                        </div>

                    </div>

                    <div class="audio-content">

                        <span class="audio-icon">🎵</span>

                        <h4>Educational Learning Music</h4>

                        <p>
                            Stay focused, relaxed and motivated.
                        </p>

                        <audio controls preload="metadata">

                            <source
                                src="audio/study-motivation.mp3"
                                type="audio/mpeg">

                            Your browser does not support HTML5 audio.

                        </audio>

                        <p class="audio-note">
                            Take a moment, focus and keep learning!
                        </p>

                    </div>

                </article>

            </div>

        </section>

    </main>


    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- ANNOUNCEMENTS -->
        <section class="sidebar-card" id="announcements">

            <span class="section-label">LATEST UPDATES</span>

            <h2>Announcements</h2>

            <article class="announcement">

                <span class="announcement-date">DEC 05, 2026</span>

                <h3>Workshop Submission</h3>

                <p>Week 1 workshop submissions are due.</p>

            </article>

            <article class="announcement">

                <span class="announcement-date">DEC 12, 2026</span>

                <h3>New Database Module</h3>

                <p>Explore new database learning materials.</p>

            </article>

            <article class="announcement">

                <span class="announcement-date">DEC 20, 2026</span>

                <h3>Revision Week</h3>

                <p>Prepare for upcoming academic assessments.</p>

            </article>

        </section>


        <!-- QUICK LINKS -->
        <section class="sidebar-card">

            <span class="section-label">QUICK ACCESS</span>

            <h2>Quick Links</h2>

            <ul class="quick-links">
                <li><a href="#courses">📚 Browse Courses</a></li>
                <li><a href="#course-management">🛠 Manage Courses</a></li>
                <li><a href="#resources">📄 Study Materials</a></li>
                <li><a href="#media">🎥 Video Lessons</a></li>
                <li><a href="#contact">✉ Contact Us</a></li>
            </ul>

        </section>


        <!-- QUOTE -->
        <section class="sidebar-quote">

            <span>❝</span>

            <p>
                Education is the most powerful weapon
                which you can use to change the world.
            </p>

            <strong>— Nelson Mandela</strong>

        </section>

    </aside>

</div>

@endsection