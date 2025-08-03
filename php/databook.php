<?php
include 'database.php'; // koneksi ke database

header('Content-Type: application/json');

// Ambil data booking terakhir
$query = "SELECT * FROM booking ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
  $data = mysqli_fetch_assoc($result);
  echo json_encode(['status' => 'success', 'data' => $data]);
} else {
  echo json_encode(['status' => 'error', 'message' => 'Tidak ada data booking']);
}
?>
