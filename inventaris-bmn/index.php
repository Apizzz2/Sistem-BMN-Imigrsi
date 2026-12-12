<?php
require_once 'inc/auth.php';

function hitung($conn, $sql) {
    return mysqli_fetch_row(mysqli_query($conn, $sql))[0] ?? 0;
}
$totalJenis  = hitung($conn, "SELECT COUNT(*) FROM barang");
$totalUnit   = hitung($conn, "SELECT COALESCE(SUM(jumlah),0) FROM barang");
$totalMutasi = hitung($conn, "SELECT COUNT(*) FROM mutasi");
$totalRuang  = hitung($conn, "SELECT COUNT(*) FROM ruangan");

// Jumlah unit per kondisi (untuk bar kondisi)
$kondisi = ['Baik'=>0, 'Rusak Ringan'=>0, 'Rusak Berat'=>0];
$q = mysqli_query($conn, "SELECT kondisi, SUM(jumlah) j FROM barang GROUP BY kondisi");
while ($r = mysqli_fetch_assoc($q)) $kondisi[$r['kondisi']] = (int)$r['j'];
$pct = fn($n) => $totalUnit ? round($n / $totalUnit * 100) : 0;

$perRuangan = mysqli_query($conn, "SELECT r.nama_ruangan, COALESCE(SUM(b.jumlah),0) unit
    FROM ruangan r LEFT JOIN barang b ON r.id_ruangan=b.id_ruangan GROUP BY r.id_ruangan ORDER BY unit DESC");
$maxUnit = hitung($conn, "SELECT COALESCE(MAX(t),0) FROM (SELECT SUM(jumlah) t FROM barang GROUP BY id_ruangan) x");

$perluCek = mysqli_query($conn, "SELECT b.kode_barang, b.nama_barang, b.kondisi, r.nama_ruangan FROM barang b
    JOIN ruangan r ON b.id_ruangan=r.id_ruangan WHERE b.kondisi!='Baik' ORDER BY b.kondisi DESC LIMIT 5");

$mutasiBaru = mysqli_query($conn, "SELECT m.tanggal, b.nama_barang, ra.nama_ruangan asal, rt.nama_ruangan tujuan
    FROM mutasi m JOIN barang b ON m.id_barang=b.id_barang
    JOIN ruangan ra ON m.ruangan_asal=ra.id_ruangan JOIN ruangan rt ON m.ruangan_tujuan=rt.id_ruangan
    ORDER BY m.tanggal DESC, m.id_mutasi DESC LIMIT 4");

$jam = (int) date('H');
$salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

include 'inc/header.php';
?>
<style>
  .hero { background: linear-gradient(120deg, #0f2744 0%, #1d4a7a 100%); color:#fff; border-radius:14px;
          padding: 28px 32px; position:relative; overflow:hidden; }
  .hero::after { content:"\F1C8"; font-family:"bootstrap-icons"; position:absolute; right:30px; top:-10px;
                 font-size:150px; opacity:.08; }
  .hero h2 { font-weight:800; margin-bottom:4px; }
  .hero p { color:#b9c9dc; margin:0; }
  .stat-strip { display:flex; background:#fff; border-radius:12px; margin-top:-22px; position:relative;
                box-shadow:0 4px 14px rgba(15,39,68,.08); margin-left:24px; margin-right:24px; }
  .stat-strip > div { flex:1; padding: 18px 24px; border-right:1px solid #e8ecf1; }
  .stat-strip > div:last-child { border-right:none; }
  .stat-strip .num { font-size:28px; font-weight:800; color:#0f2744; line-height:1.1; }
  .stat-strip .lbl { font-size:13px; color:#64748b; }
  .panel { background:#fff; border-radius:12px; padding:22px 24px; height:100%; box-shadow:0 1px 3px rgba(15,39,68,.06); }
  .panel h6 { font-weight:700; margin-bottom:18px; }
  .kbar { display:flex; height:14px; border-radius:7px; overflow:hidden; margin-bottom:14px; background:#eef1f5; }
  .legend-row { display:flex; justify-content:space-between; font-size:14px; padding:6px 0; }
  .dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:8px; }
  .room-row { margin-bottom:14px; font-size:14px; }
  .room-bar { height:8px; background:#eef1f5; border-radius:4px; margin-top:5px; }
  .room-bar div { height:100%; background:#1d4a7a; border-radius:4px; }
  .list-item { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e2e8f0; font-size:14px; }
  .list-item:last-child { border-bottom:none; }
  .timeline { border-left:2px solid #dbe3ec; margin-left:6px; padding-left:18px; }
  .timeline .t { position:relative; padding-bottom:14px; font-size:14px; }
  .timeline .t::before { content:""; position:absolute; left:-24px; top:5px; width:10px; height:10px; border-radius:50%; background:#c9a227; }
</style>

<div class="hero">
  <h2><?= $salam ?>, <?= e(explode(' ', $_SESSION['nama'])[0]) ?></h2>
  <p>Pantau aset Barang Milik Negara Kantor Imigrasi dalam satu tempat.</p>
</div>
<div class="stat-strip mb-4">
  <div><div class="num"><?= $totalJenis ?></div><div class="lbl">Jenis barang</div></div>
  <div><div class="num"><?= $totalUnit ?></div><div class="lbl">Total unit</div></div>
  <div><div class="num"><?= $totalRuang ?></div><div class="lbl">Ruangan</div></div>
  <div><div class="num"><?= $totalMutasi ?></div><div class="lbl">Mutasi tercatat</div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="panel">
      <h6>Kondisi Barang</h6>
      <div class="kbar">
        <div style="width:<?= $pct($kondisi['Baik']) ?>%;background:#16a34a"></div>
        <div style="width:<?= $pct($kondisi['Rusak Ringan']) ?>%;background:#f59e0b"></div>
        <div style="width:<?= $pct($kondisi['Rusak Berat']) ?>%;background:#dc2626"></div>
      </div>
      <div class="legend-row"><span><span class="dot" style="background:#16a34a"></span>Baik</span><b><?= $kondisi['Baik'] ?> unit · <?= $pct($kondisi['Baik']) ?>%</b></div>
      <div class="legend-row"><span><span class="dot" style="background:#f59e0b"></span>Rusak Ringan</span><b><?= $kondisi['Rusak Ringan'] ?> unit · <?= $pct($kondisi['Rusak Ringan']) ?>%</b></div>
      <div class="legend-row"><span><span class="dot" style="background:#dc2626"></span>Rusak Berat</span><b><?= $kondisi['Rusak Berat'] ?> unit · <?= $pct($kondisi['Rusak Berat']) ?>%</b></div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="panel">
      <h6>Sebaran Unit per Ruangan</h6>
      <?php while ($r = mysqli_fetch_assoc($perRuangan)): ?>
      <div class="room-row">
        <div class="d-flex justify-content-between"><span><?= e($r['nama_ruangan']) ?></span><b><?= $r['unit'] ?></b></div>
        <div class="room-bar"><div style="width:<?= $maxUnit ? round($r['unit']/$maxUnit*100) : 0 ?>%"></div></div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="panel">
      <div class="d-flex justify-content-between"><h6>Barang Perlu Perhatian</h6><a href="barang.php?kondisi=Rusak+Berat" class="small">Lihat semua</a></div>
      <?php $ada=false; while ($b = mysqli_fetch_assoc($perluCek)): $ada=true; ?>
      <div class="list-item">
        <div><b><?= e($b['nama_barang']) ?></b><br><small class="text-muted"><?= e($b['kode_barang']) ?> · <?= e($b['nama_ruangan']) ?></small></div>
        <span class="badge bg-<?= $b['kondisi']=='Rusak Berat'?'danger':'warning text-dark' ?>"><?= $b['kondisi'] ?></span>
      </div>
      <?php endwhile; if (!$ada): ?><p class="text-muted mb-0">Semua barang dalam kondisi baik.</p><?php endif; ?>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="panel">
      <h6>Mutasi Terakhir</h6>
      <?php $ada=false; ?>
      <div class="timeline">
      <?php while ($m = mysqli_fetch_assoc($mutasiBaru)): $ada=true; ?>
        <div class="t"><b><?= e($m['nama_barang']) ?></b><br>
          <small class="text-muted"><?= e($m['asal']) ?> → <?= e($m['tujuan']) ?> · <?= date('d/m/Y', strtotime($m['tanggal'])) ?></small></div>
      <?php endwhile; ?>
      </div>
      <?php if (!$ada): ?><p class="text-muted mb-0">Belum ada mutasi. <a href="mutasi.php">Catat sekarang</a></p><?php endif; ?>
    </div>
  </div>
</div>
<?php include 'inc/footer.php'; ?>
