<?php
include 'db_connection.php';

$result = $conn->query("SELECT * FROM candidates");

$candidates = [];
while ($row = $result->fetch_assoc()) {
    $candidates[] = $row;
}

header('Content-Type: application/json');
echo json_encode($candidates);
?>
