<?php
session_start();

$admin_user = 'admin'; // Define admin credentials
$admin_pass = 'password'; // Use a more secure password

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['loggedin'] = true;
        header('Location: admin-dashboard.php');
    } else {
        echo "<script>alert('Invalid login credentials!');</script>";
        header('Location: admin-login.html');
    }
}
?>

