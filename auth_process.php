<?php
session_start();
include_once 'config/Database.php';
include_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $role = 'student';

    if (str_ends_with($email, '@informatix.ac.id')) {
        $role = 'instructor';
    }

    if ($user->register($name, $email, $password, $role)) {
        header("Location: register.php?success=1");
    } else {
        header("Location: register.php?error=1");
    }
}

elseif (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $userData = $user->login($email, $password);

    if ($userData) {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['nama'] = $userData['name'];
        $_SESSION['role'] = $userData['role'];
        
        if ($userData['role'] == 'instructor') {
            header("Location: dashboard_instructor.php");
        } else {
            header("Location: dashboard_student.php");
        }
    } else {
        header("Location: login.php?error=1");
    }
} 
else {
    header("Location: login.php");
}
?>