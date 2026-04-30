<?php
include "../config/database.php";

$id = $_GET['id'] ?? null;
if (!$id) {
  die("ID tidak ditemukan");
}

$stmt = $conn->prepare("DELETE FROM pelanggan WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  header("Location: index.php");
  exit;
} else {
  echo "Gagal hapus data";
}
?>
