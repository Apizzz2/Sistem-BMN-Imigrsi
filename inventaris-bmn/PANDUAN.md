# Panduan Sistem Inventaris BMN – Kantor Imigrasi

## A. Cara Menjalankan (5 menit)

1. **Install XAMPP** (https://www.apachefriends.org), lalu buka XAMPP Control Panel → klik **Start** di Apache dan MySQL.
2. **Copy folder** `inventaris-bmn` ke `C:\xampp\htdocs\`.
3. Buka browser → `http://localhost/phpmyadmin` → tab **Import** → pilih file `database.sql` → klik **Go**.
4. Buka `http://localhost/inventaris-bmn`.
5. Login pakai:
   - **admin / admin123** → bisa kelola semua data
   - **pimpinan / admin123** → cuma bisa lihat data dan cetak laporan

> Kalau MySQL kamu ada password-nya, ubah `$pass` di `config/koneksi.php`.

---

## B. Belajar Cara Buatnya (urutan yang disarankan)

Kalau mau benar-benar paham (biar aman pas ditanya penguji), coba ketik ulang sendiri dengan urutan ini. Tiap langkah langsung dites dulu di browser.

### Langkah 1 – Rancang database dulu
Sebelum ngoding, tentukan **tabel apa saja** yang dibutuhkan. Lihat `database.sql`:

| Tabel | Isinya | Relasi |
|---|---|---|
| `users` | akun login (admin & pimpinan) | – |
| `kategori` | jenis barang (Elektronik, Mebel, dll) | – |
| `ruangan` | lokasi barang + penanggung jawab | – |
| `barang` | data inti BMN | punya `id_kategori` & `id_ruangan` |
| `mutasi` | riwayat pindah ruangan | punya `id_barang`, ruangan asal/tujuan, `id_user` |

`FOREIGN KEY` dipakai biar data nyambung. Misalnya, kategori yang masih dipakai barang nggak bisa dihapus. Tabel ini nanti jadi bahan **ERD** di laporan.

### Langkah 2 – Koneksi database (`config/koneksi.php`)
- `mysqli_connect()` dipakai buat menyambung PHP ke MySQL.
- `session_start()` biar sistem bisa "ingat" siapa yang sedang login.
- Fungsi `e()` dipakai buat mengamankan teks yang ditampilkan (mencegah XSS).

Cara tes: buat file kosong yang isinya `require 'config/koneksi.php'; echo "OK";`. Kalau muncul OK, berarti koneksinya berhasil.

### Langkah 3 – Login (`login.php`, `logout.php`, `inc/auth.php`)
- Password disimpan dalam bentuk **hash** (`password_hash`), bukan teks biasa. Saat login dicek pakai `password_verify()`.
- Query pakai **prepared statement** (`mysqli_prepare` + `bind_param`) supaya aman dari **SQL Injection**. Ini poin bagus buat disebut pas seminar.
- `auth.php` di-`require` di setiap halaman. Kalau belum login, user dilempar ke halaman login.
- `hanyaAdmin()` dipakai buat membatasi halaman khusus admin (hak akses / multi-role).

### Langkah 4 – Template (`inc/header.php`, `inc/footer.php`)
Sidebar dan layout ditulis sekali, lalu di-`include` di tiap halaman. Jadi nggak perlu copy-paste HTML berulang. Tampilan pakai **Bootstrap 5** lewat CDN.

### Langkah 5 – CRUD sederhana dulu: Kategori (`kategori.php`)
Ini pola dasar yang nanti dipakai di semua menu, **pahami betul yang ini**:
1. Kalau ada `$_POST['simpan']`: kalau `id` terisi → **UPDATE**, kalau kosong → **INSERT**.
2. Kalau ada `$_GET['hapus']` → **DELETE** (dibungkus `try/catch` biar ada pesan kalau datanya masih dipakai).
3. Kalau ada `$_GET['edit']` → ambil datanya, lalu isi ke form.
4. Terakhir, **SELECT** semua data dan tampilkan di tabel.

### Langkah 6 – Ruangan (`ruangan.php`)
Polanya sama persis dengan kategori, cuma kolomnya nambah satu (penanggung jawab). Bagus buat latihan.

### Langkah 7 – Data Barang (`barang.php`)
Masih pola CRUD yang sama, ditambah:
- **JOIN** ke tabel kategori & ruangan biar yang tampil nama, bukan angka ID.
- Dropdown kategori/ruangan diambil dari database.
- **Pencarian** (`LIKE '%...%'`) dan **filter kondisi**.
- Badge warna untuk kondisi: hijau = Baik, kuning = Rusak Ringan, merah = Rusak Berat.

### Langkah 8 – Mutasi Barang (`mutasi.php`)
Ini fitur yang bikin sistem nggak "cuma CRUD":
- Saat barang dipindah, ada **2 proses**: catat ke tabel `mutasi` + ubah `id_ruangan` di tabel `barang`.
- Dua proses itu dibungkus **transaksi** (`begin_transaction` → `commit`), jadi kalau salah satu gagal, semuanya batal. Ini juga poin bagus buat seminar.
- Ada validasi: ruangan tujuan nggak boleh sama dengan ruangan asal.

### Langkah 9 – Dashboard (`index.php`)
Isinya query `COUNT` dan `SUM` buat angka ringkasan, plus `GROUP BY` buat sebaran barang per ruangan.

### Langkah 10 – Laporan (`laporan.php`)
- Bisa difilter per ruangan dan kondisi.
- Tombol **Cetak** membuka halaman khusus berisi kop surat + tanda tangan, yang otomatis memanggil `window.print()`. Dari situ bisa langsung **Save as PDF**.

---

## C. Fitur per Hak Akses (buat Use Case Diagram)

| Fitur | Admin (TU) | Pimpinan |
|---|---|---|
| Login / Logout | ✓ | ✓ |
| Lihat dashboard | ✓ | ✓ |
| Kelola kategori & ruangan | ✓ | – |
| Tambah/edit/hapus barang | ✓ | – |
| Lihat & cari barang | ✓ | ✓ |
| Catat mutasi barang | ✓ | – |
| Lihat riwayat mutasi | ✓ | ✓ |
| Cetak laporan | ✓ | ✓ |

## D. Ide Pengembangan (kalau dosen minta nambah)
- Upload foto barang
- Cetak label/QR code untuk ditempel di barang
- Export laporan ke Excel
- Menu kelola user
