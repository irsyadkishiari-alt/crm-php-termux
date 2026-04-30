<?php
session_start();
if (isset($_SESSION['login'])) {
  header("Location: ../dashboard/index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center vh-100 bg-light">

<div class="card p-4 shadow" style="width: 350px;">
  <h3 class="text-center mb-3">Login</h3>
  <?php if (isset($_GET['error'])) { ?>
<div class="alert alert-danger">Login gagal</div>
<?php } ?>
  <form method="POST" action="proses_login.php">

    <div class="mb-3">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>

    <div class="mb-3">
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>

  </form>
</div>

</body>
</html>
