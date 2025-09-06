<?php
include 'db_connection.php';

$sql = "
    SELECT c.id, c.name, c.party, c.symbol, COUNT(v.id) AS votes
    FROM candidates c
    LEFT JOIN votes v ON c.id = v.candidate_id
    GROUP BY c.id, c.name, c.party, c.symbol
    ORDER BY votes DESC
";

$result = $conn->query($sql);

$results = [];
while ($row = $result->fetch_assoc()) {
    $results[] = $row;
}

header('Content-Type: application/json');
echo json_encode($results);
?>
