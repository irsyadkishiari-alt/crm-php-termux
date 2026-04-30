<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

include "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if (empty($nama) || empty($email) || empty($no_hp)) {
        $error = "Semua field wajib diisi!";
    } else {
        $stmt = $conn->prepare("INSERT INTO pelanggan (nama, email, no_hp) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $no_hp);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>➕ Tambah Pelanggan</h2>

<a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

<?php if (isset($error)) { ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" class="card p-4">

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">No HP</label>
    <input type="text" name="no_hp" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-primary">Simpan</button>

</form>

</body>
</html>
