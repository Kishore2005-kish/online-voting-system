<?php
include 'db.php';

$sql = "SELECT candidates.name AS candidate_name, COUNT(votes.id) AS vote_count 
        FROM candidates 
        LEFT JOIN votes ON candidates.id = votes.candidate_id 
        GROUP BY candidates.id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Voting Results</h1>";
    echo "<table border='1'><tr><th>Candidate</th><th>Votes</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['candidate_name']}</td><td>{$row['vote_count']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "No results yet.";
}

$conn->close();
?>