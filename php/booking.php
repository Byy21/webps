<?php
header("Content-Type: application/json");
include("database.php");

// Ambil data JSON mentah
$json = file_get_contents("php://input");
file_put_contents("debug-json.txt", $json); // DEBUGGING: Lihat hasil di file

// Decode JSON
$data = json_decode($json, true);

// Validasi isi
if (!$data || !isset($data['name'])) {
    echo json_encode(["status" => "error", "message" => "Data kosong atau format JSON salah."]);
    exit;
}

// Ambil semua data
$nama = $data['name'];
$nohp = $data['nohp'];
$tanggal = $data['date'];
$jenis = $data['jenis'];
$mulai = $data['mulai'];
$akhir = $data['akhir'];
$durasi = $data['durasi'];
$hargaPerJam = ['PS3' => 5000, 'PS4' => 7000, 'PS5' => 10000];
$total_harga = $hargaPerJam[$jenis] * intval($durasi);
$status = $data['status'];

// SQL insert
$sql = "INSERT INTO booking (nama, no_hp, tanggal, jenis_ps, jam_mulai, jam_akhir, durasi, total_harga, status)
        VALUES ('$nama', '$nohp', '$tanggal', '$jenis', '$mulai', '$akhir', $durasi, $total_harga, '$status')";

// Eksekusi dan respon
if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Data berhasil disimpan."]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan ke database: " . mysqli_error($conn)]);
}
?>
