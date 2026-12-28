<?php

require_once 'auth_check.php';
require_once 'connect.php';

$id = (int)($_GET['id'] ?? 0);

$message = '';
$success = false;

if ($id <= 0) {

    $message = 'Invalid course ID.';

} else {

    try {

        $stmt = $pdo->prepare("
            DELETE FROM Courses
            WHERE CourseID = ?
        ");

        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $success = true;
        } else {
            $message = 'Course not found.';
        }

    } catch (PDOException $e) {

        $message = 'Unable to delete this course. It may have related resources.';
    }
}

// Load Blade
require_once 'blade.php';

echo $blade->run('delete', [
    'message' => $message,
    'success' => $success
]);