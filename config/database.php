<?php
$conn = new mysqli("127.0.0.1", "root", "", "crm_app");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
