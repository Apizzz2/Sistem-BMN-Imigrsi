<?php
require_once 'inc/auth.php';

$pesan = "";

// PROSES MUTASI: catat riwayat + pindahkan ruangan barang
if (isset($_POST['simpan']) && isAdmin()) {
    $id_barang = (int) $_POST['id_barang'];
    $tujuan    = (int) $_POST['ruangan_tujuan'];
    $tanggal   = $_POST['tanggal'];
    $ket       = $_POST['keterangan'];

    $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_ruangan FROM barang WHERE id_barang=$id_barang"));
    $asal = $barang['id_ruangan'];

    if ($asal == $tujuan) {
        $pesan = "Ruangan tujuan tidak boleh sama dengan ruangan asal.";
    } else {
        // Pakai transaksi: dua query harus berhasil semua atau batal semua
        mysqli_begin_transaction($conn);
        $stmt = mysqli_prepare($conn, "INSERT INTO mutasi (id_barang, ruangan_asal, ruangan_tujuan, tanggal, keterangan, id_user) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "iiissi", $id_barang, $asal, $tujuan, $tanggal, $ket, $_SESSION['id_user']);
        mysqli_stmt_execute($stmt);
        mysqli_query($conn, "UPDATE barang SET id_ruangan=$tujuan WHERE id_barang=$id_barang");
        mysqli_commit($conn);
        $pesan = "Mutasi barang berhasil dicatat.";
    }
}

$barangList = mysqli_query($conn, "SELECT b.id_barang, b.kode_barang, b.nama_barang, r.nama_ruangan FROM barang b JOIN ruangan r ON b.id_ruangan=r.id_ruangan ORDER BY b.kode_barang");
$ruangan    = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY nama_ruangan");
$riwayat    = mysqli_query($conn, "SELECT m.*, b.kode_barang, b.nama_barang, ra.nama_ruangan asal, rt.nama_ruangan tujuan, u.nama petugas
    FROM mutasi m
    JOIN barang b ON m.id_barang=b.id_barang
    JOIN ruangan ra ON m.ruangan_asal=ra.id_ruangan
    JOIN ruangan rt ON m.ruangan_tujuan=rt.id_ruangan
    JOIN users u ON m.id_user=u.id_user
    ORDER BY m.tanggal DESC, m.id_mutasi DESC");

include 'inc/header.php';
?>
<h3 class="mb-3">Mutasi Barang</h3>
<?php if ($pesan): ?><div class="alert alert-info"><?= $pesan ?></div><?php endif; ?>

<?php if (isAdmin()): ?>
<div class="card mb-4"><div class="card-body">
  <h5>Catat Perpindahan Barang</h5>
  <form method="post" class="row g-2">
    <div class="col-md-4"><label>Barang</label>
      <select name="id_barang" class="form-select" required>
        <?php while ($b = mysqli_fetch_assoc($barangList)): ?>
        <option value="<?= $b['id_barang'] ?>"><?= e($b['kode_barang'].' - '.$b['nama_barang'].' (di '.$b['nama_ruangan'].')') ?></option>
        <?php endwhile; ?>
      </select></div>
    <div class="col-md-3"><label>Pindah ke Ruangan</label>
      <select name="ruangan_tujuan" class="form-select" required>
        <?php while ($r = mysqli_fetch_assoc($ruangan)): ?>
        <option value="<?= $r['id_ruangan'] ?>"><?= e($r['nama_ruangan']) ?></option>
        <?php endwhile; ?>
      </select></div>
    <div class="col-md-2"><label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-md-3"><label>Keterangan</label>
      <input name="keterangan" class="form-control" placeholder="Alasan pemindahan"></div>
    <div class="col-12"><button name="simpan" class="btn btn-primary">Simpan Mutasi</button></div>
  </form>
</div></div>
<?php endif; ?>

<h5>Riwayat Mutasi</h5>
<table class="table table-bordered bg-white">
  <tr class="table-light"><th>No</th><th>Tanggal</th><th>Barang</th><th>Dari</th><th>Ke</th><th>Keterangan</th><th>Petugas</th></tr>
  <?php $no=1; while ($m = mysqli_fetch_assoc($riwayat)): ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= date('d-m-Y', strtotime($m['tanggal'])) ?></td>
    <td><?= e($m['kode_barang'].' - '.$m['nama_barang']) ?></td>
    <td><?= e($m['asal']) ?></td>
    <td><?= e($m['tujuan']) ?></td>
    <td><?= e($m['keterangan']) ?></td>
    <td><?= e($m['petugas']) ?></td>
  </tr>
  <?php endwhile; ?>
  <?php if ($no == 1): ?><tr><td colspan="7" class="text-center text-muted">Belum ada riwayat mutasi</td></tr><?php endif; ?>
</table>
<?php include 'inc/footer.php'; ?>
