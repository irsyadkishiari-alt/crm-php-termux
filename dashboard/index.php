<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

include "../config/database.php";

// total pelanggan
$total = $conn->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc();

// data hari ini
$today = $conn->query("SELECT COUNT(*) as today FROM pelanggan WHERE DATE(created_at)=CURDATE()")->fetch_assoc();

// data grafik
$chart = $conn->query("
  SELECT DATE(created_at) as tanggal, COUNT(*) as jumlah 
  FROM pelanggan 
  GROUP BY DATE(created_at)
");

$tanggal = [];
$jumlah = [];

while ($row = $chart->fetch_assoc()) {
  $tanggal[] = $row['tanggal'];
  $jumlah[] = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="container mt-4">

<h2 class="mb-4">📊 Dashboard</h2>

<div class="mb-3">
  <a href="../pelanggan/index.php" class="btn btn-primary">Kelola Data</a>
  <a href="../export/export_csv.php" class="btn btn-warning">Export</a>
  <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
</div>

<div class="row mb-4">
  <div class="col-md-6">
    <div class="card p-3 shadow-sm">
      <h5>Total Pelanggan</h5>
      <h3><?php echo $total['total']; ?></h3>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-3 shadow-sm">
      <h5>Data Hari Ini</h5>
      <h3><?php echo $today['today']; ?></h3>
    </div>
  </div>
</div>

<div class="card p-4 shadow-sm">
  <h5>Grafik Pelanggan</h5>
  <canvas id="myChart"></canvas>
</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($tanggal); ?>,
        datasets: [{
            label: 'Jumlah per Hari',
            data: <?php echo json_encode($jumlah); ?>,
        }]
    }
});
</script>

</body>
</html>
