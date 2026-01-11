<?php
header('Content-Type: application/json; charset=utf-8');
require 'db_config.php';

$id = $_POST['id'] ?? '';
if ($id === '' || !is_numeric($id)) {
  echo json_encode(["success" => false, "message" => "ID tidak valid"]);
  exit;
}

$stmt = $koneksi->prepare("DELETE FROM fasilitas_kesehatan WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Lokasi berhasil dihapus"]);
} else {
  echo json_encode(["success" => false, "message" => "Gagal hapus: " . $koneksi->error]);
}

$stmt->close();
$koneksi->close();
?>
