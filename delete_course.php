<?php
session_start();
include_once 'config/Database.php';
include_once 'classes/Course.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $course = new Course($db);
    
    if ($course->delete($_GET['id'])) {
        header("Location: dashboard_instructor.php?msg=deleted");
    } else {
        header("Location: dashboard_instructor.php?msg=error");
    }
} else {
    header("Location: dashboard_instructor.php");
}
?>
