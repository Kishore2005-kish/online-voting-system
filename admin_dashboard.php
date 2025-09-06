<?php
session_start();
include 'db_connection.php';


if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $usn = $_POST['usn'];
    $name = $_POST['name'];
    $password = $_POST['password']; // Consider hashing the password
    $branch = $_POST['branch'];
    $batch = $_POST['batch'];

    // Insert the new student into the database
    $stmt = $conn->prepare("INSERT INTO students (usn, name, password, branch, batch) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $usn, $name, $password, $branch, $batch);

    if ($stmt->execute()) {
        $success_message = "Student added successfully.";
    } else {
        $error_message = "Error adding student.";
    }
}


$sql = "SELECT c.name AS candidate_name, v.post, COUNT(*) AS votes
        FROM votes v
        JOIN candidates c ON v.candidate_id = c.id
        GROUP BY v.candidate_id, v.post
        ORDER BY v.post";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | Voting System</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f4;
    }
    h2 {
        background-color: #4CAF50;
        color: white;
        padding: 15px;
        text-align: center;
    }
    h3 {
        margin: 20px 0;
        color: #333;
    }
    form {
        background-color: white;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        margin: 20px auto;
    }
    input[type="text"], input[type="password"], input[type="submit"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #45a049;
    }
    table {
        width: 100%;
        margin: 20px 0;
        border-collapse: collapse;
    }
    table, th, td {
        border: 1px solid #ddd;
    }
    th, td {
        padding: 8px;
        text-align: center;
    }
    th {
        background-color: #4CAF50;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    p {
        text-align: center;
    }
    a {
        color: #4CAF50;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
  </style>
</head>
<body>

<h2>Welcome Admin</h2>

<!-- Add Student Form -->
<h3>Add New Student</h3>
<form method="POST">
    <input type="text" name="usn" placeholder="USN" required><br>
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="text" name="branch" placeholder="Branch" required><br>
    <input type="text" name="batch" placeholder="Batch" required><br>
    <input type="submit" name="add_student" value="Add Student">
</form>

<?php

if (isset($success_message)) {
    echo "<p style='color: green; text-align: center;'>$success_message</p>";
}
if (isset($error_message)) {
    echo "<p style='color: red; text-align: center;'>$error_message</p>";
}
?>

<!-- Election Results Section -->
<h3>Election Results</h3>
<table>
    <tr>
        <th>Post</th>
        <th>Candidate</th>
        <th>Votes</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['post']) ?></td>
            <td><?= htmlspecialchars($row['candidate_name']) ?></td>
            <td><?= htmlspecialchars($row['votes']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<!-- Logout link -->
<p><a href="logout.php">Logout</a></p>

</body>
</html>
