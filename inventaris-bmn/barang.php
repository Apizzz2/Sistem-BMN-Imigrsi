<?php
require_once 'inc/auth.php';

$pesan = "";

// SIMPAN barang (khusus admin)
if (isset($_POST['simpan']) && isAdmin()) {
    $f = $_POST;
    try {
        if (!empty($f['id'])) {
            $stmt = mysqli_prepare($conn, "UPDATE barang SET kode_barang=?, nama_barang=?, id_kategori=?, id_ruangan=?, merk=?, tahun_perolehan=?, jumlah=?, kondisi=?, keterangan=? WHERE id_barang=?");
            mysqli_stmt_bind_param($stmt, "ssiisiissi", $f['kode_barang'], $f['nama_barang'], $f['id_kategori'], $f['id_ruangan'],
                $f['merk'], $f['tahun_perolehan'], $f['jumlah'], $f['kondisi'], $f['keterangan'], $f['id']);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO barang (kode_barang, nama_barang, id_kategori, id_ruangan, merk, tahun_perolehan, jumlah, kondisi, keterangan) VALUES (?,?,?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "ssiisiiss", $f['kode_barang'], $f['nama_barang'], $f['id_kategori'], $f['id_ruangan'],
                $f['merk'], $f['tahun_perolehan'], $f['jumlah'], $f['kondisi'], $f['keterangan']);
        }
        mysqli_stmt_execute($stmt);
        $pesan = "Data barang berhasil disimpan.";
    } catch (mysqli_sql_exception $ex) {
        $pesan = "Gagal simpan: kode barang sudah dipakai.";
    }
}

// HAPUS barang
if (isset($_GET['hapus']) && isAdmin()) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang=$id");
    $pesan = "Barang berhasil dihapus.";
}

// Data untuk form edit
$edit = null;
if (isset($_GET['edit']) && isAdmin()) {
    $id = (int) $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id_barang=$id"));
}
$showForm = isAdmin() && ($edit || isset($_GET['tambah']));

// PENCARIAN & FILTER
$cari    = $_GET['cari'] ?? '';
$kondisi = $_GET['kondisi'] ?? '';
$where = "WHERE 1=1";
if ($cari !== '') {
    $c = mysqli_real_escape_string($conn, $cari);
    $where .= " AND (b.nama_barang LIKE '%$c%' OR b.kode_barang LIKE '%$c%' OR b.merk LIKE '%$c%')";
}
if (in_array($kondisi, ['Baik','Rusak Ringan','Rusak Berat'])) {
    $where .= " AND b.kondisi='$kondisi'";
}

$data = mysqli_query($conn, "SELECT b.*, k.nama_kategori, r.nama_ruangan FROM barang b
    JOIN kategori k ON b.id_kategori=k.id_kategori
    JOIN ruangan r ON b.id_ruangan=r.id_ruangan $where ORDER BY b.kode_barang");

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
$ruangan  = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY nama_ruangan");

include 'inc/header.php';
?>
<h3 class="mb-3">Data Barang</h3>
<?php if ($pesan): ?><div class="alert alert-info"><?= $pesan ?></div><?php endif; ?>

<?php if ($showForm): ?>
<div class="card mb-4"><div class="card-body">
  <h5><?= $edit ? 'Edit' : 'Tambah' ?> Barang</h5>
  <form method="post" action="barang.php" class="row g-2">
    <input type="hidden" name="id" value="<?= $edit['id_barang'] ?? '' ?>">
    <div class="col-md-3"><label>Kode Barang</label>
      <input name="kode_barang" class="form-control" required value="<?= e($edit['kode_barang'] ?? '') ?>" placeholder="BMN-ELK-003"></div>
    <div class="col-md-5"><label>Nama Barang</label>
      <input name="nama_barang" class="form-control" required value="<?= e($edit['nama_barang'] ?? '') ?>"></div>
    <div class="col-md-4"><label>Merk / Tipe</label>
      <input name="merk" class="form-control" value="<?= e($edit['merk'] ?? '') ?>"></div>
    <div class="col-md-3"><label>Kategori</label>
      <select name="id_kategori" class="form-select" required>
        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id_kategori'] ?>" <?= ($edit['id_kategori'] ?? '')==$k['id_kategori']?'selected':'' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endwhile; ?>
      </select></div>
    <div class="col-md-3"><label>Ruangan</label>
      <select name="id_ruangan" class="form-select" required>
        <?php while ($r = mysqli_fetch_assoc($ruangan)): ?>
        <option value="<?= $r['id_ruangan'] ?>" <?= ($edit['id_ruangan'] ?? '')==$r['id_ruangan']?'selected':'' ?>><?= e($r['nama_ruangan']) ?></option>
        <?php endwhile; ?>
      </select></div>
    <div class="col-md-2"><label>Tahun Perolehan</label>
      <input type="number" name="tahun_perolehan" class="form-control" min="1990" max="2100" value="<?= e($edit['tahun_perolehan'] ?? date('Y')) ?>"></div>
    <div class="col-md-2"><label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" min="1" value="<?= e($edit['jumlah'] ?? 1) ?>"></div>
    <div class="col-md-2"><label>Kondisi</label>
      <select name="kondisi" class="form-select">
        <?php foreach (['Baik','Rusak Ringan','Rusak Berat'] as $kd): ?>
        <option <?= ($edit['kondisi'] ?? '')==$kd?'selected':'' ?>><?= $kd ?></option>
        <?php endforeach; ?>
      </select></div>
    <div class="col-12"><label>Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="2"><?= e($edit['keterangan'] ?? '') ?></textarea></div>
    <div class="col-12">
      <button name="simpan" class="btn btn-primary">Simpan</button>
      <a href="barang.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div></div>
<?php endif; ?>

<div class="d-flex justify-content-between mb-2">
  <form class="d-flex gap-2" method="get">
    <input name="cari" class="form-control" placeholder="Cari nama / kode / merk" value="<?= e($cari) ?>">
    <select name="kondisi" class="form-select">
      <option value="">Semua Kondisi</option>
      <?php foreach (['Baik','Rusak Ringan','Rusak Berat'] as $kd): ?>
      <option <?= $kondisi==$kd?'selected':'' ?>><?= $kd ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-primary">Cari</button>
  </form>
  <?php if (isAdmin()): ?><a href="?tambah=1" class="btn btn-success">+ Tambah Barang</a><?php endif; ?>
</div>

<table class="table table-bordered table-hover bg-white">
  <tr class="table-light">
    <th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Ruangan</th>
    <th>Tahun</th><th>Jml</th><th>Kondisi</th><?php if (isAdmin()): ?><th>Aksi</th><?php endif; ?>
  </tr>
  <?php $no=1; while ($b = mysqli_fetch_assoc($data)):
        $warna = ['Baik'=>'success','Rusak Ringan'=>'warning','Rusak Berat'=>'danger'][$b['kondisi']]; ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= e($b['kode_barang']) ?></td>
    <td><?= e($b['nama_barang']) ?><br><small class="text-muted"><?= e($b['merk']) ?></small></td>
    <td><?= e($b['nama_kategori']) ?></td>
    <td><?= e($b['nama_ruangan']) ?></td>
    <td><?= e($b['tahun_perolehan']) ?></td>
    <td><?= $b['jumlah'] ?></td>
    <td><span class="badge bg-<?= $warna ?>"><?= $b['kondisi'] ?></span></td>
    <?php if (isAdmin()): ?>
    <td>
      <a href="?edit=<?= $b['id_barang'] ?>" class="btn btn-sm btn-warning">Edit</a>
      <a href="?hapus=<?= $b['id_barang'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus barang ini? Riwayat mutasinya juga ikut terhapus.')">Hapus</a>
    </td>
    <?php endif; ?>
  </tr>
  <?php endwhile; ?>
  <?php if ($no == 1): ?><tr><td colspan="9" class="text-center text-muted">Data tidak ditemukan</td></tr><?php endif; ?>
</table>
<?php include 'inc/footer.php'; ?>
