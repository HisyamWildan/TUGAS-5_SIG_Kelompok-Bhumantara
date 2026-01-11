<?php
header('Content-Type: application/json; charset=utf-8');
require 'db_config.php';

$data = [];
$sql = "SELECT * FROM fasilitas_kesehatan ORDER BY id DESC";
$result = $koneksi->query($sql);

if ($result) {
  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }
}

echo json_encode([
  "success" => true,
  "data" => $data
], JSON_UNESCAPED_UNICODE);

$koneksi->close();
?>
