<?php
require_once 'inc/auth.php';

$id_ruangan = (int) ($_GET['ruangan'] ?? 0);
$kondisi    = $_GET['kondisi'] ?? '';
$cetak      = isset($_GET['cetak']);

$where = "WHERE 1=1";
if ($id_ruangan) $where .= " AND b.id_ruangan=$id_ruangan";
if (in_array($kondisi, ['Baik','Rusak Ringan','Rusak Berat'])) $where .= " AND b.kondisi='$kondisi'";

$data = mysqli_query($conn, "SELECT b.*, k.nama_kategori, r.nama_ruangan FROM barang b
    JOIN kategori k ON b.id_kategori=k.id_kategori
    JOIN ruangan r ON b.id_ruangan=r.id_ruangan $where ORDER BY r.nama_ruangan, b.kode_barang");
$ruangan = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY nama_ruangan");

$bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$tglIndo = date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');

// ===== MODE CETAK (halaman bersih untuk print / save PDF) =====
if ($cetak): ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Laporan Inventaris BMN</title>
<style>
  body { font-family: "Times New Roman", serif; font-size: 12pt; margin: 30px; }
  .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 15px; }
  .kop h3, .kop h4 { margin: 2px; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #000; padding: 5px; font-size: 11pt; }
  th { background: #ddd; }
  .ttd { width: 250px; float: right; text-align: center; margin-top: 40px; }
  @media print { .noprint { display: none; } }
</style></head>
<body onload="window.print()">
  <div class="kop">
    <h4>KEMENTERIAN IMIGRASI DAN PEMASYARAKATAN REPUBLIK INDONESIA</h4>
    <h3>KANTOR IMIGRASI</h3>
    <small>Laporan Inventaris Barang Milik Negara (BMN)</small>
  </div>
  <table>
    <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Merk</th><th>Kategori</th><th>Ruangan</th><th>Tahun</th><th>Jml</th><th>Kondisi</th></tr>
    <?php $no=1; $total=0; while ($b = mysqli_fetch_assoc($data)): $total += $b['jumlah']; ?>
    <tr>
      <td align="center"><?= $no++ ?></td><td><?= e($b['kode_barang']) ?></td><td><?= e($b['nama_barang']) ?></td>
      <td><?= e($b['merk']) ?></td><td><?= e($b['nama_kategori']) ?></td><td><?= e($b['nama_ruangan']) ?></td>
      <td align="center"><?= e($b['tahun_perolehan']) ?></td><td align="center"><?= $b['jumlah'] ?></td><td><?= $b['kondisi'] ?></td>
    </tr>
    <?php endwhile; ?>
    <tr><th colspan="7">Total Unit</th><th><?= $total ?></th><th></th></tr>
  </table>
  <div class="ttd">
    <?= $tglIndo ?><br>Mengetahui,<br>Kepala Subbagian Tata Usaha<br><br><br><br>
    ( ................................ )
  </div>
</body></html>
<?php exit; endif;

// ===== MODE NORMAL =====
include 'inc/header.php';
?>
<h3 class="mb-3">Laporan Inventaris</h3>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-4">
    <select name="ruangan" class="form-select">
      <option value="0">Semua Ruangan</option>
      <?php while ($r = mysqli_fetch_assoc($ruangan)): ?>
      <option value="<?= $r['id_ruangan'] ?>" <?= $id_ruangan==$r['id_ruangan']?'selected':'' ?>><?= e($r['nama_ruangan']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select name="kondisi" class="form-select">
      <option value="">Semua Kondisi</option>
      <?php foreach (['Baik','Rusak Ringan','Rusak Berat'] as $kd): ?>
      <option <?= $kondisi==$kd?'selected':'' ?>><?= $kd ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-5">
    <button class="btn btn-outline-primary">Tampilkan</button>
    <button name="cetak" value="1" formtarget="_blank" class="btn btn-success">Cetak Laporan</button>
  </div>
</form>

<table class="table table-bordered bg-white">
  <tr class="table-light"><th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Ruangan</th><th>Jml</th><th>Kondisi</th></tr>
  <?php $no=1; while ($b = mysqli_fetch_assoc($data)): ?>
  <tr>
    <td><?= $no++ ?></td><td><?= e($b['kode_barang']) ?></td><td><?= e($b['nama_barang']) ?></td>
    <td><?= e($b['nama_kategori']) ?></td><td><?= e($b['nama_ruangan']) ?></td><td><?= $b['jumlah'] ?></td><td><?= $b['kondisi'] ?></td>
  </tr>
  <?php endwhile; ?>
  <?php if ($no == 1): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada data</td></tr><?php endif; ?>
</table>
<?php include 'inc/footer.php'; ?>
