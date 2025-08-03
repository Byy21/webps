<?php
include "database.php";

$result = $conn->query("SELECT * FROM unit_ps");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[$row['jenis_ps']] = $row;
}

echo json_encode($data);
?>
