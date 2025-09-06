<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $party = trim($_POST['party'] ?? '');
    $symbol = trim($_POST['symbol'] ?? '');
    $position = trim($_POST['position'] ?? '');

    if ($name && $party && $symbol && $position) {
        $sql = "INSERT INTO candidates (name, party, symbol, position) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $party, $symbol, $position);

        if ($stmt->execute()) {
            echo "Candidate added successfully.";
        } else {
            echo "Error adding candidate: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "All fields are required.";
    }

    $conn->close();
}
?>
