<?php
session_start();

// Database connection
$servername = "localhost"; // Your server's address
$username = "root"; // MySQL username
$password = ""; // MySQL password
$dbname = "online_voting"; // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form inputs
    $usn = mysqli_real_escape_string($conn, $_POST['usn']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to find user by USN
    $sql = "SELECT * FROM students WHERE usn = '$usn'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the user's data from the database
        $row = $result->fetch_assoc();

        // Verify the password
        if ($password === $row['password']) {
            // Correct password, start the session and redirect to the voting page
            $_SESSION['usn'] = $row['usn'];  // Store USN in session
            $_SESSION['name'] = $row['name'];  // Store the user's name in session
            header("Location: vote.html");  // Redirect to the voting page
            exit();
        } else {
            // Incorrect password
            echo "Invalid password!";
        }
    } else {
        // No user found with the provided USN
        echo "No user found with this USN!";
    }
}

// Close the connection
$conn->close();
?>
