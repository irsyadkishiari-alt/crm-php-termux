<?php
session_start();

// proteksi login
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

include "../config/database.php";

// ambil data pelanggan
$result = $conn->query("SELECT * FROM pelanggan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Data Pelanggan</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h2 class="mb-4">📋 Data Pelanggan</h2>
<p class="text-muted">Kelola data pelanggandenhan mudah</p>
<div class="mb-3">
  <a href="tambah.php" class="btn btn-primary">+ Tambah</a>
  <a href="../dashboard/index.php" class="btn btn-success">Dashboard</a>
  <a href="../export/export_csv.php" class="btn btn-warning">Export CSV</a>
  <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
</div>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>Email</th>
  <th>No HP</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo htmlspecialchars($row['nama']); ?></td>
  <td><?php echo htmlspecialchars($row['email']); ?></td>
  <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
  <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
    <a href="hapus.php?id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Yakin ingin menghapus data ini?')" 
       class="btn btn-sm btn-danger">Hapus</a>
  </td>
</tr>
<?php } ?>
</tbody>

</table>

</body>
</html>
