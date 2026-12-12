<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['id_user'])) { header("Location: index.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepared statement supaya aman dari SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - SI Inventaris BMN</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body { font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; margin:0; }
    .left { flex:1.1; background:linear-gradient(140deg,#0f2744,#1d4a7a); color:#fff; padding:60px; display:flex; flex-direction:column; justify-content:space-between; }
    .left h1 { font-weight:800; font-size:40px; line-height:1.2; }
    .left p { color:#b9c9dc; max-width:420px; }
    .logo { width:52px; height:52px; border-radius:12px; background:#c9a227; color:#0f2744; display:flex; align-items:center; justify-content:center; font-size:26px; }
    .right { flex:1; display:flex; align-items:center; justify-content:center; background:#fff; padding:40px; }
    .right form { width:100%; max-width:360px; }
    .form-control { padding:12px 14px; }
    .btn-login { background:#0f2744; color:#fff; padding:12px; font-weight:600; }
    .btn-login:hover { background:#1d4a7a; color:#fff; }
    @media (max-width:768px){ body{flex-direction:column;} .left{padding:32px;} .left h1{font-size:28px;} }
  </style>
</head>
<body>
  <div class="left">
    <div class="logo"><i class="bi bi-box-seam"></i></div>
    <div>
      <h1>Sistem Informasi<br>Inventaris BMN</h1>
      <p>Pencatatan barang, kondisi, lokasi ruangan, dan mutasi aset Kantor Imigrasi secara terkomputerisasi.</p>
    </div>
    <small style="color:#7f97b4">&copy; <?= date('Y') ?> Kantor Imigrasi</small>
  </div>
  <div class="right">
    <form method="post">
      <h3 class="fw-bold mb-1">Masuk</h3>
      <p class="text-muted mb-4">Silakan login dengan akun Anda</p>
      <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control mb-3" required autofocus>
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control mb-4" required>
      <button class="btn btn-login w-100">Login</button>
    </form>
  </div>
</body>
</html>
