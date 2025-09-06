<?php
// Database connection
$servername = "localhost"; // or the IP address of your server
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "online_voting"; // The database name you created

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
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $batch = mysqli_real_escape_string($conn, $_POST['batch']);

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data into students table
    $sql = "INSERT INTO students (usn, name, password, branch, batch) VALUES ('$usn', '$name', '$hashed_password', '$branch', '$batch')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
