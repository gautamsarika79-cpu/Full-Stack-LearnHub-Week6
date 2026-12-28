<header class="site-header" id="home">

    <div class="container header-container">

        <a href="#home" class="brand">
            <span class="brand-icon">📚</span>

            <div>
                <h1>LearnHub</h1>
                <p>Learn Today, Lead Tomorrow</p>
            </div>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#course-management">Manage Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#announcements">News</a></li>
                <li><a href="#contact">Contact</a></li>

                @if ($isLoggedIn)

                    <li>
                        <span>Welcome, {{ $username }}</span>
                    </li>

                    <li>
                        <a href="logout.php">Logout</a>
                    </li>

                @else

                    <li>
                        <a href="login.php">Login</a>
                    </li>

                    <li>
                        <a href="register.php">Register</a>
                    </li>

                @endif

            </ul>
        </nav>

    </div>

</header>