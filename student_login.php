<?php
session_start();
include 'db_connection.php'; // Make sure this file exists and connects correctly

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usn = $_POST['usn'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM students WHERE usn = ? AND password = ?");
    $stmt->bind_param("ss", $usn, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['usn'] = $usn; // Save login session
        header("Location: localhost/online_voting/vote.html");
        exit();
    } else {
        echo "Invalid USN or Password!";
    }

    $stmt->close();
}

$conn->close();
?>
