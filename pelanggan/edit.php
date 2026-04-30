<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

include "../config/database.php";

$id = $_GET['id'] ?? null;
if (!$id) {
  die("ID tidak ditemukan");
}

// ambil data lama
$stmt = $conn->prepare("SELECT * FROM pelanggan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
  die("Data tidak ada");
}

// proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if (empty($nama) || empty($email) || empty($no_hp)) {
        $error = "Semua field wajib diisi!";
    } else {
        $stmt = $conn->prepare("UPDATE pelanggan SET nama=?, email=?, no_hp=? WHERE id=?");
        $stmt->bind_param("sssi", $nama, $email, $no_hp, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>✏️ Edit Pelanggan</h2>

<a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

<?php if (isset($error)) { ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" class="card p-4">

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control"
           value="<?php echo htmlspecialchars($data['nama']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="<?php echo htmlspecialchars($data['email']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">No HP</label>
    <input type="text" name="no_hp" class="form-control"
           value="<?php echo htmlspecialchars($data['no_hp']); ?>" required>
  </div>

  <button type="submit" class="btn btn-primary">Update</button>

</form>

</body>
</html>
