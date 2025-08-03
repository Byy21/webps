<?php
include "database.php";

$data = json_decode(file_get_contents("php://input"), true);

$jenis = $data["jenis_ps"];
$total = (int)$data["total_unit"];
$disewa = (int)$data["disewa"];
$tersedia = (int)$data["tersedia"];

$sql = "UPDATE unit_ps 
        SET total_unit = $total, disewa = $disewa, tersedia = $tersedia 
        WHERE jenis_ps = '$jenis'";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "msg" => $conn->error]);
}
?>
