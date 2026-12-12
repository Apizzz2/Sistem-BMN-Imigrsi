<?php $page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SI Inventaris BMN - Kantor Imigrasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f6f9; }
    .sidebar { min-height: 100vh; background: #1f3a5f; }
    .sidebar a { color: #cfd8e3; text-decoration: none; display: block; padding: 10px 20px; }
    .sidebar a:hover, .sidebar a.active { background: #2c5282; color: #fff; }
    .brand { color: #fff; padding: 20px; font-weight: bold; border-bottom: 1px solid #2c5282; }
  </style>
</head>
<body>
<div class="container-fluid">
<div class="row">
  <nav class="col-md-2 sidebar p-0">
    <div class="brand">INVENTARIS BMN<br><small class="fw-normal">Kantor Imigrasi</small></div>
    <a href="index.php" class="<?= $page=='index.php'?'active':'' ?>">Dashboard</a>
    <a href="barang.php" class="<?= $page=='barang.php'?'active':'' ?>">Data Barang</a>
    <?php if (isAdmin()): ?>
    <a href="kategori.php" class="<?= $page=='kategori.php'?'active':'' ?>">Kategori</a>
    <a href="ruangan.php" class="<?= $page=='ruangan.php'?'active':'' ?>">Ruangan</a>
    <?php endif; ?>
    <a href="mutasi.php" class="<?= $page=='mutasi.php'?'active':'' ?>">Mutasi Barang</a>
    <a href="laporan.php" class="<?= $page=='laporan.php'?'active':'' ?>">Laporan</a>
    <a href="logout.php" onclick="return confirm('Yakin mau logout?')">Logout</a>
  </nav>
  <main class="col-md-10 p-4">
    <div class="d-flex justify-content-between mb-3">
      <span></span>
      <span class="text-muted">Login sebagai: <b><?= e($_SESSION['nama']) ?></b> (<?= e($_SESSION['role']) ?>)</span>
    </div>
