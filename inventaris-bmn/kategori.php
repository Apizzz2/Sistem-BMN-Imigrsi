<?php
require_once 'inc/auth.php';
hanyaAdmin();

$pesan = "";

// SIMPAN (tambah / edit)
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_kategori'];
    if (!empty($_POST['id'])) {
        $stmt = mysqli_prepare($conn, "UPDATE kategori SET nama_kategori=? WHERE id_kategori=?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $_POST['id']);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
    }
    mysqli_stmt_execute($stmt);
    $pesan = "Data kategori berhasil disimpan.";
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    try {
        mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id");
        $pesan = "Kategori berhasil dihapus.";
    } catch (mysqli_sql_exception $ex) {
        $pesan = "Gagal hapus: kategori masih dipakai oleh data barang.";
    }
}

// Ambil data untuk form edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori=$id"));
}

$data = mysqli_query($conn, "SELECT k.*, (SELECT COUNT(*) FROM barang b WHERE b.id_kategori=k.id_kategori) jml FROM kategori k ORDER BY nama_kategori");
include 'inc/header.php';
?>
<h3 class="mb-3">Data Kategori</h3>
<?php if ($pesan): ?><div class="alert alert-info"><?= $pesan ?></div><?php endif; ?>

<div class="row">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5><?= $edit ? 'Edit' : 'Tambah' ?> Kategori</h5>
      <form method="post" action="kategori.php">
        <input type="hidden" name="id" value="<?= $edit['id_kategori'] ?? '' ?>">
        <input type="text" name="nama_kategori" class="form-control mb-2" placeholder="Nama kategori"
               value="<?= e($edit['nama_kategori'] ?? '') ?>" required>
        <button name="simpan" class="btn btn-primary">Simpan</button>
        <?php if ($edit): ?><a href="kategori.php" class="btn btn-secondary">Batal</a><?php endif; ?>
      </form>
    </div></div>
  </div>
  <div class="col-md-8">
    <table class="table table-bordered bg-white">
      <tr class="table-light"><th>No</th><th>Nama Kategori</th><th>Jumlah Barang</th><th>Aksi</th></tr>
      <?php $no=1; while ($k = mysqli_fetch_assoc($data)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= e($k['nama_kategori']) ?></td>
        <td><?= $k['jml'] ?></td>
        <td>
          <a href="?edit=<?= $k['id_kategori'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="?hapus=<?= $k['id_kategori'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
<?php include 'inc/footer.php'; ?>
