<?php
header('Content-Type: application/json; charset=utf-8');
require 'db_config.php';

$nama      = trim($_POST['nama'] ?? '');
$kategori  = trim($_POST['kategori'] ?? '');
$alamat    = trim($_POST['alamat'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$latitude  = $_POST['latitude'] ?? '';
$longitude = $_POST['longitude'] ?? '';

if ($nama === '' || $kategori === '' || $latitude === '' || $longitude === '') {
  echo json_encode(["success" => false, "message" => "Field wajib: nama, kategori, latitude, longitude"]);
  exit;
}

if (!is_numeric($latitude) || !is_numeric($longitude)) {
  echo json_encode(["success" => false, "message" => "Latitude/Longitude harus angka"]);
  exit;
}

$stmt = $koneksi->prepare("INSERT INTO fasilitas_kesehatan (nama, kategori, alamat, deskripsi, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssdd", $nama, $kategori, $alamat, $deskripsi, $latitude, $longitude);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Lokasi berhasil disimpan"]);
} else {
  echo json_encode(["success" => false, "message" => "Gagal menyimpan: " . $koneksi->error]);
}

$stmt->close();
$koneksi->close();
?>
