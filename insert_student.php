<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $course = isset($_POST['course']) ? trim($_POST['course']) : '';

    if ($name === '' || $email === '' || $course === '') {
        http_response_code(400);
        echo 'Missing required fields';
        $conn = null;
        exit;
    }

    try {
        $stmt = $conn->prepare('INSERT INTO students (name, email, course) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $course]);
        echo 'Student inserted successfully!';
        $stmt = null;
    } catch (PDOException $e) {
        http_response_code(500);
        echo 'Database error: ' . $e->getMessage();
        $stmt = null;
        $conn = null;
        exit;
    }
}

$conn = null;
?>