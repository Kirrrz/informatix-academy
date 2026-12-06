<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] == 'instructor') {
    header("Location: dashboard_instructor.php");
} else {
    header("Location: dashboard_student.php"); 
}
?>