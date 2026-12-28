<?php

require_once 'session_config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'functions.php';
require_once 'connect.php';

// FEATURED COURSES
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and web design fundamentals to build modern websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer displaying programming code",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Database Systems",
        "description" => "Understand SQL, database management, relationships and data organization.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database and computer technology",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],
    [
        "title" => "Academic Writing",
        "description" => "Improve essay writing, referencing, research and communication skills.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=600",
        "alt" => "Notebook and pen for academic writing",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Develop problem-solving skills through algebra, statistics and calculations.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt" => "Mathematical equations written on a board",
        "category" => [
            "Level" => "Advanced",
            "Length" => 4
        ]
    ]
];

// ARRAY FUNCTIONS
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

// SEARCH, FILTER AND PAGINATION
$search = trim($_GET['search'] ?? '');
$levelFilter = (int)($_GET['level'] ?? 0);

$currentPage = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;

$databaseError = null;
$dbCourses = [];
$levels = [];
$totalCourses = 0;
$totalPages = 1;

try {

    // Retrieve available levels
    $levels = $pdo->query("
        SELECT LevelID, LevelName
        FROM Levels
        ORDER BY LevelName
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Build search and filter conditions
    $conditions = [];
    $params = [];

    if ($search !== '') {

        $conditions[] = "
            (c.CourseTitle LIKE ? OR c.Description LIKE ?)
        ";

        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if ($levelFilter > 0) {

        $conditions[] = "c.LevelID = ?";
        $params[] = $levelFilter;
    }

    $where = $conditions
        ? 'WHERE ' . implode(' AND ', $conditions)
        : '';

    // Count matching courses
    $countStmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM Courses c
        $where
    ");

    $countStmt->execute($params);

    $totalCourses = (int)$countStmt->fetchColumn();

    // Calculate pagination
    $totalPages = max(
        1,
        (int)ceil($totalCourses / $perPage)
    );

    $currentPage = min($currentPage, $totalPages);

    $offset = ($currentPage - 1) * $perPage;

    // Fetch courses for current page
    $stmt = $pdo->prepare("
        SELECT
            c.CourseID,
            c.CourseTitle,
            c.Description,
            c.ImagePath,
            c.ImageAlt,
            c.DurationWeeks,
            l.LevelName
        FROM Courses c
        LEFT JOIN Levels l ON c.LevelID = l.LevelID
        $where
        ORDER BY c.CourseID ASC
        LIMIT $perPage OFFSET $offset
    ");

    $stmt->execute($params);

    $dbCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $databaseError = "Unable to retrieve courses from the database.";
}

// LOAD BLADE
require_once 'blade.php';

// SEND DATA TO VIEW
echo $blade->run('index', [
    'featuredCourses' => $featuredCourses,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks,
    'dbCourses' => $dbCourses,
    'databaseError' => $databaseError,
    'search' => $search,
    'levelFilter' => $levelFilter,
    'levels' => $levels,
    'currentPage' => $currentPage,
    'totalPages' => $totalPages,
    'totalCourses' => $totalCourses
]);