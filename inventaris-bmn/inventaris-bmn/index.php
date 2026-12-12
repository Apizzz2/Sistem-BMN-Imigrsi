<?php
require_once 'inc/auth.php';

// Ambil angka ringkasan untuk dashboard
function hitung($conn, $sql) {
    return mysqli_fetch_row(mysqli_query($conn, $sql))[0] ?? 0;
}
$totalJenis  = hitung($conn, "SELECT COUNT(*) FROM barang");
$totalUnit   = hitung($conn, "SELECT COALESCE(SUM(jumlah),0) FROM barang");
$rusak       = hitung($conn, "SELECT COUNT(*) FROM barang WHERE kondisi != 'Baik'");
$totalMutasi = hitung($conn, "SELECT COUNT(*) FROM mutasi");

$perRuangan = mysqli_query($conn, "SELECT r.nama_ruangan, COUNT(b.id_barang) jml, COALESCE(SUM(b.jumlah),0) unit
    FROM ruangan r LEFT JOIN barang b ON r.id_ruangan = b.id_ruangan GROUP BY r.id_ruangan");

include 'inc/header.php';
?>
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card border-primary"><div class="card-body">
    <div class="text-muted">Jenis Barang</div><h2><?= $totalJenis ?></h2></div></div></div>
  <div class="col-md-3"><div class="card border-success"><div class="card-body">
    <div class="text-muted">Total Unit</div><h2><?= $totalUnit ?></h2></div></div></div>
  <div class="col-md-3"><div class="card border-danger"><div class="card-body">
    <div class="text-muted">Barang Rusak</div><h2><?= $rusak ?></h2></div></div></div>
  <div class="col-md-3"><div class="card border-warning"><div class="card-body">
    <div class="text-muted">Riwayat Mutasi</div><h2><?= $totalMutasi ?></h2></div></div></div>
</div>

<div class="card"><div class="card-header">Sebaran Barang per Ruangan</div>
<div class="card-body">
<table class="table table-bordered">
  <tr class="table-light"><th>Ruangan</th><th>Jenis Barang</th><th>Total Unit</th></tr>
  <?php while ($r = mysqli_fetch_assoc($perRuangan)): ?>
  <tr><td><?= e($r['nama_ruangan']) ?></td><td><?= $r['jml'] ?></td><td><?= $r['unit'] ?></td></tr>
  <?php endwhile; ?>
</table>
</div></div>
<?php include 'inc/footer.php'; ?>
