<?php
header('Content-Type: application/json; charset=utf-8');
require 'db_config.php';

$id        = $_POST['id'] ?? '';
$nama      = trim($_POST['nama'] ?? '');
$kategori  = trim($_POST['kategori'] ?? '');
$alamat    = trim($_POST['alamat'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$latitude  = $_POST['latitude'] ?? '';
$longitude = $_POST['longitude'] ?? '';

if ($id === '' || !is_numeric($id)) {
  echo json_encode(["success" => false, "message" => "ID tidak valid"]);
  exit;
}

if ($nama === '' || $kategori === '' || $latitude === '' || $longitude === '') {
  echo json_encode(["success" => false, "message" => "Field wajib: nama, kategori, latitude, longitude"]);
  exit;
}

if (!is_numeric($latitude) || !is_numeric($longitude)) {
  echo json_encode(["success" => false, "message" => "Latitude/Longitude harus angka"]);
  exit;
}

$stmt = $koneksi->prepare("UPDATE fasilitas_kesehatan SET nama=?, kategori=?, alamat=?, deskripsi=?, latitude=?, longitude=? WHERE id=?");
$stmt->bind_param("ssssddi", $nama, $kategori, $alamat, $deskripsi, $latitude, $longitude, $id);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Lokasi berhasil diupdate"]);
} else {
  echo json_encode(["success" => false, "message" => "Gagal update: " . $koneksi->error]);
}

$stmt->close();
$koneksi->close();
?>
