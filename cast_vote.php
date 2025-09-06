<?php
include 'db_connection.php';

$usn = $_POST['usn'] ?? '';
$candidate_id = $_POST['candidate_id'] ?? '';

if (!$usn || !$candidate_id) {
    echo "Missing data!";
    exit;
}


$check = $conn->prepare("SELECT * FROM votes WHERE voter_usn = ?");
$check->bind_param("s", $usn);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "You have already voted!";
} else {
    $stmt = $conn->prepare("INSERT INTO votes (voter_usn, candidate_id) VALUES (?, ?)");
    $stmt->bind_param("si", $usn, $candidate_id);
    if ($stmt->execute()) {
        echo "Vote cast successfully!";
    } else {
        echo "Failed to cast vote.";
    }
}
?>
