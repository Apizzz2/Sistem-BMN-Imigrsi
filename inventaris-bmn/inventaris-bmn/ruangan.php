<?php
require_once 'inc/auth.php';
hanyaAdmin();

$pesan = "";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_ruangan'];
    $pj   = $_POST['penanggung_jawab'];
    if (!empty($_POST['id'])) {
        $stmt = mysqli_prepare($conn, "UPDATE ruangan SET nama_ruangan=?, penanggung_jawab=? WHERE id_ruangan=?");
        mysqli_stmt_bind_param($stmt, "ssi", $nama, $pj, $_POST['id']);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO ruangan (nama_ruangan, penanggung_jawab) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt, "ss", $nama, $pj);
    }
    mysqli_stmt_execute($stmt);
    $pesan = "Data ruangan berhasil disimpan.";
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    try {
        mysqli_query($conn, "DELETE FROM ruangan WHERE id_ruangan=$id");
        $pesan = "Ruangan berhasil dihapus.";
    } catch (mysqli_sql_exception $ex) {
        $pesan = "Gagal hapus: ruangan masih berisi barang atau ada di riwayat mutasi.";
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ruangan WHERE id_ruangan=$id"));
}

$data = mysqli_query($conn, "SELECT r.*, (SELECT COUNT(*) FROM barang b WHERE b.id_ruangan=r.id_ruangan) jml FROM ruangan r ORDER BY nama_ruangan");
include 'inc/header.php';
?>
<h3 class="mb-3">Data Ruangan</h3>
<?php if ($pesan): ?><div class="alert alert-info"><?= $pesan ?></div><?php endif; ?>

<div class="row">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5><?= $edit ? 'Edit' : 'Tambah' ?> Ruangan</h5>
      <form method="post" action="ruangan.php">
        <input type="hidden" name="id" value="<?= $edit['id_ruangan'] ?? '' ?>">
        <input type="text" name="nama_ruangan" class="form-control mb-2" placeholder="Nama ruangan"
               value="<?= e($edit['nama_ruangan'] ?? '') ?>" required>
        <input type="text" name="penanggung_jawab" class="form-control mb-2" placeholder="Penanggung jawab"
               value="<?= e($edit['penanggung_jawab'] ?? '') ?>">
        <button name="simpan" class="btn btn-primary">Simpan</button>
        <?php if ($edit): ?><a href="ruangan.php" class="btn btn-secondary">Batal</a><?php endif; ?>
      </form>
    </div></div>
  </div>
  <div class="col-md-8">
    <table class="table table-bordered bg-white">
      <tr class="table-light"><th>No</th><th>Ruangan</th><th>Penanggung Jawab</th><th>Jml Barang</th><th>Aksi</th></tr>
      <?php $no=1; while ($r = mysqli_fetch_assoc($data)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= e($r['nama_ruangan']) ?></td>
        <td><?= e($r['penanggung_jawab']) ?></td>
        <td><?= $r['jml'] ?></td>
        <td>
          <a href="?edit=<?= $r['id_ruangan'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="?hapus=<?= $r['id_ruangan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus ruangan ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
<?php include 'inc/footer.php'; ?>
