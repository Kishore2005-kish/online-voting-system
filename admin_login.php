<?php
session_start();

$admin_user = "admin";
$admin_pass = "admin123";

if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
    $_SESSION['isAdmin'] = true;
    header("Location: admin.html");
    exit();
} else {
    echo "<script>alert('Incorrect login');window.location.href='admin-login.html';</script>";
}
?>
