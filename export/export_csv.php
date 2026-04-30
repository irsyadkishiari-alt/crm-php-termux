<?php
error_reporting(0);
ini_set('display_errors', 0);

include "../config/database.php";

// WAJIB: header harus paling atas
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data_pelanggan.csv"');

// buka output
$output = fopen("php://output", "w");

// header kolom
fputcsv($output, ['ID','Nama','Email','No HP','Tanggal'], ",", '"', "\\");

// ambil data
$query = $conn->query("SELECT * FROM pelanggan");

while ($row = $query->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['nama'],
        $row['email'],
        $row['no_hp'],
        $row['created_at']
    ], ",", '"', "\\");
}

fclose($output);
exit;
