<?php
// Proses dan tampilan form produk
$id = $id ?? null;
$d = ['nama_produk' => '', 'harga' => '', 'stok' => ''];
// Mode edit: ambil data lama berdasarkan ID
if ($id !== null) {
    $found = $produk->cari($id);
    if (!$found) { go('error', 'Data produk tidak ditemukan.'); }
    $d = $found;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ['nama_produk' => input('nama_produk'), 'harga' => input('harga'), 'stok' => input('stok')];
    // Periksa token CSRF dan validasi input
    $errors = $produk->validasi($d, $id);
    if (!valid_token()) { $errors[] = 'Sesi tidak valid, silakan kirim ulang.'; }
    // Bila lolos, simpan lalu tampilkan notifikasi sukses
    if (!$errors) {
        $produk->simpan($d, $id);
        go('success', $id === null ? 'Produk berhasil ditambahkan.' : 'Produk berhasil diperbarui.');
    }
    $_SESSION['flash'] = ['error', implode(' ', $errors)];
}
$title = ($id === null ? 'Tambah' : 'Edit') . ' Produk';
$active = 'produk';
require __DIR__ . '/header.php';
?>
<?php /* Tampilan form dengan token CSRF */ ?>
<form method="post" class="card card-body shadow-sm col-lg-6">
  <input type="hidden" name="csrf" value="<?= e(token()) ?>">
  <label class="form-label" for="nama_produk">Nama Produk</label>
  <input class="form-control mb-3" id="nama_produk" name="nama_produk" maxlength="100" required value="<?= e($d['nama_produk']) ?>">
  <label class="form-label" for="harga">Harga (Rp)</label>
  <input class="form-control mb-3" id="harga" name="harga" inputmode="numeric" maxlength="10" required value="<?= e($d['harga']) ?>">
  <label class="form-label" for="stok">Stok</label>
  <input class="form-control mb-3" id="stok" name="stok" inputmode="numeric" maxlength="10" required value="<?= e($d['stok']) ?>">
  <button class="btn btn-success">Simpan</button>
  <a class="btn btn-outline-secondary" href="index.php">Batal</a>
</form>
<?php require __DIR__ . '/footer.php';
