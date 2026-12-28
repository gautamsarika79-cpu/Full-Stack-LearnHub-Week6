<?php

require_once 'auth_check.php';
require_once 'connect.php';

$id = (int)($_GET['id'] ?? 0);

// Fetch existing course
$stmt = $pdo->prepare("
    SELECT * FROM Courses
    WHERE CourseID = ?
");

$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die('Course not found.');
}

$message = '';
$success = false;

// Original form values
$old = [
    'CourseTitle' => $course['CourseTitle'],
    'Description' => $course['Description'],
    'DurationWeeks' => $course['DurationWeeks'],
    'LevelID' => $course['LevelID']
];

// Update course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['CourseTitle'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $duration = (int)($_POST['DurationWeeks'] ?? 0);
    $levelID = (int)($_POST['LevelID'] ?? 0);

    $old = [
        'CourseTitle' => $title,
        'Description' => $description,
        'DurationWeeks' => $_POST['DurationWeeks'] ?? '',
        'LevelID' => $_POST['LevelID'] ?? ''
    ];

    if (
        $title !== '' &&
        $description !== '' &&
        $duration > 0 &&
        $levelID > 0
    ) {

        try {

            $stmt = $pdo->prepare("
                UPDATE Courses
                SET CourseTitle = ?,
                    Description = ?,
                    DurationWeeks = ?,
                    LevelID = ?
                WHERE CourseID = ?
            ");

            $stmt->execute([
                $title,
                $description,
                $duration,
                $levelID,
                $id
            ]);

            $success = true;

        } catch (PDOException $e) {

            $message = 'Error updating course. Please try again.';
        }

    } else {

        $message = 'Please fill in all fields correctly.';
    }
}

// Fetch course levels
$levels = $pdo->query("
    SELECT * FROM Levels
")->fetchAll(PDO::FETCH_ASSOC);

// Load Blade
require_once 'blade.php';

echo $blade->run('edit', [
    'id' => $id,
    'course' => $course,
    'old' => $old,
    'levels' => $levels,
    'message' => $message,
    'success' => $success
]);