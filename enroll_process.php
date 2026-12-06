<?php
session_start();
include_once 'config/Database.php';
include_once 'classes/Course.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $course_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $database = new Database();
    $db = $database->getConnection();
    $course = new Course($db);

    if ($course->enroll($user_id, $course_id)) {
        header("Location: dashboard_student.php?success=enrolled");
    } else {
        header("Location: dashboard_student.php?error=already_owned");
    }
} else {
    header("Location: dashboard_student.php");
}
?>