<?php

// Check authentication
require_once 'auth_check.php';

// Connect to database
require_once 'connect.php';

$message = '';
$success = false;

// Preserve previously typed values
$old = [
    'CourseTitle' => '',
    'Description' => '',
    'DurationWeeks' => '',
    'LevelID' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['CourseTitle'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $duration = (int)($_POST['DurationWeeks'] ?? 0);
    $levelID = (int)($_POST['LevelID'] ?? 0);

    // Keep entered values if validation fails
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
                INSERT INTO Courses
                (CourseTitle, Description, DurationWeeks, LevelID)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $title,
                $description,
                $duration,
                $levelID
            ]);

            $success = true;

        } catch (PDOException $e) {

            $message = 'Error adding course. Please try again.';
        }

    } else {

        $message = 'Please fill in all fields correctly.';
    }
}

// Retrieve course levels
$levels = $pdo->query("
    SELECT * FROM Levels
")->fetchAll(PDO::FETCH_ASSOC);

// Load Blade
require_once 'blade.php';

// Send data to Blade view
echo $blade->run('create', [
    'message' => $message,
    'success' => $success,
    'levels' => $levels,
    'old' => $old
]);