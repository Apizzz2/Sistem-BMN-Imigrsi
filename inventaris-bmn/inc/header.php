<?php $page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SI Inventaris BMN - Kantor Imigrasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root { --navy:#0f2744; --navy2:#173a63; --gold:#c9a227; --bg:#eef1f5; }
    body { background: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color:#1e293b; }
    .sidebar { position: fixed; top:0; left:0; bottom:0; width:240px; background: var(--navy); padding-top: 10px; z-index: 10; }
    .brand { display:flex; align-items:center; gap:12px; padding: 18px 22px 22px; color:#fff; }
    .brand .logo { width:42px; height:42px; border-radius:10px; background: var(--gold); color: var(--navy);
                   display:flex; align-items:center; justify-content:center; font-size:22px; }
    .brand b { display:block; font-size:15px; letter-spacing:.5px; }
    .brand small { color:#93a7c1; font-size:12px; }
    .menu-label { color:#5d7898; font-size:11px; font-weight:700; letter-spacing:1px; padding: 14px 24px 6px; }
    .sidebar a { color:#c4d1e0; text-decoration:none; display:flex; align-items:center; gap:12px;
                 padding: 10px 24px; font-size:14px; border-left: 3px solid transparent; }
    .sidebar a i { font-size:17px; }
    .sidebar a:hover { background: var(--navy2); color:#fff; }
    .sidebar a.active { background: var(--navy2); color:#fff; border-left-color: var(--gold); font-weight:600; }
    .content { margin-left:240px; min-height:100vh; }
    .topbar { background:#fff; padding: 14px 32px; display:flex; justify-content:space-between; align-items:center;
              border-bottom:1px solid #dde3ea; }
    .topbar .user { display:flex; align-items:center; gap:10px; font-size:14px; }
    .avatar { width:36px; height:36px; border-radius:50%; background: var(--navy); color:#fff;
              display:flex; align-items:center; justify-content:center; font-weight:700; }
    .main { padding: 28px 32px; }
    h3 { font-weight:800; }
    .table { background:#fff; border-radius:10px; overflow:hidden; }
    .table th { background:#f6f8fb !important; font-size:13px; text-transform:uppercase; letter-spacing:.4px; color:#64748b; }
    .table td, .table th { vertical-align: middle; padding: 11px 14px; border-color:#e5e9ef; }
    .card { border:none; border-radius:12px; box-shadow: 0 1px 3px rgba(15,39,68,.08); }
    .btn-primary { background: var(--navy); border-color: var(--navy); }
    .btn-primary:hover { background: var(--navy2); border-color: var(--navy2); }
    @media (max-width: 768px) { .sidebar { position:static; width:100%; } .content { margin-left:0; } }
  </style>
</head>
<body>
<nav class="sidebar">
  <div class="brand">
    <div class="logo"><i class="bi bi-box-seam"></i></div>
    <div><b>INVENTARIS BMN</b><small>Kantor Imigrasi</small></div>
  </div>
  <div class="menu-label">UTAMA</div>
  <a href="index.php" class="<?= $page=='index.php'?'active':'' ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>
  <a href="barang.php" class="<?= $page=='barang.php'?'active':'' ?>"><i class="bi bi-archive"></i> Data Barang</a>
  <a href="mutasi.php" class="<?= $page=='mutasi.php'?'active':'' ?>"><i class="bi bi-arrow-left-right"></i> Mutasi Barang</a>
  <a href="laporan.php" class="<?= $page=='laporan.php'?'active':'' ?>"><i class="bi bi-printer"></i> Laporan</a>
  <?php if (isAdmin()): ?>
  <div class="menu-label">DATA MASTER</div>
  <a href="kategori.php" class="<?= $page=='kategori.php'?'active':'' ?>"><i class="bi bi-tags"></i> Kategori</a>
  <a href="ruangan.php" class="<?= $page=='ruangan.php'?'active':'' ?>"><i class="bi bi-door-open"></i> Ruangan</a>
  <?php endif; ?>
  <div class="menu-label">AKUN</div>
  <a href="logout.php" onclick="return confirm('Yakin mau logout?')"><i class="bi bi-box-arrow-left"></i> Logout</a>
</nav>
<div class="content">
  <div class="topbar">
    <span class="text-muted"><?= date('d/m/Y') ?></span>
    <div class="user">
      <div class="text-end"><b><?= e($_SESSION['nama']) ?></b><br><small class="text-muted text-capitalize"><?= e($_SESSION['role']) ?></small></div>
      <div class="avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)) ?></div>
    </div>
  </div>
  <div class="main">
