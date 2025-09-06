<?php
// vote.php

session_start(); // Start session

// Check if the user is logged in
if (!isset($_SESSION['usn'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

include('db_connect.php');

// Process the voting
if (isset($_POST['post_id']) && isset($_POST['candidate'])) {
    $usn = $_SESSION['usn'];
    $post_id = $_POST['post_id'];
    $candidate = $_POST['candidate'];

    // Insert vote into the votes table
    $sql = "INSERT INTO votes (usn, post_id, candidate) VALUES ('$usn', '$post_id', '$candidate')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Vote successfully recorded!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote | Online Voting</title>
    <!-- Add your CSS here -->
</head>
<body>
    <h2>Select Post and Vote</h2>

    <form action="vote.php" method="post">
        <label for="post">Select Post:</label>
        <select name="post_id" required>
            <option value="1">President</option>
            <option value="2">Vice President</option>
            <option value="3">Secretary</option>
            <!-- Add more posts as required -->
        </select><br><br>

        <label for="candidate">Select Candidate:</label>
        <select name="candidate" required>
            <!-- List candidates dynamically from the database -->
            <option value="1">Candidate 1</option>
            <option value="2">Candidate 2</option>
            <option value="3">Candidate 3</option>
        </select><br><br>

        <button type="submit">Submit Vote</button>
    </form>

    <a href="logout.php">Logout</a>
</body>
</html>
