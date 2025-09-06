<?php
// session_start(); // Remove or comment out if not using sessions
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $usn = trim($_POST['usn'] ?? '');
    $branch = trim($_POST['branch'] ?? '');
    $batch = trim($_POST['batch'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name && $usn && $branch && $batch && $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students (name, usn, branch, batch, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $usn, $branch, $batch, $password);

        if ($stmt->execute()) {
            echo "Student added successfully.";
        } else {
            echo "Error adding student: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "All fields are required.";
    }

    $conn->close();
}
?>
