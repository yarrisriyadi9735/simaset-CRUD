<?php
// Proses dan tampilan form pengguna
$id = $id ?? null;
$d = ['nama' => '', 'email' => ''];
// Mode edit: ambil data lama berdasarkan ID
if ($id !== null) {
    $found = $pengguna->cari($id);
    if (!$found) { go('error', 'Data pengguna tidak ditemukan.'); }
    $d = $found;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ['nama' => input('nama'), 'email' => input('email')];
    // Periksa token CSRF dan validasi input
    $errors = $pengguna->validasi($d, $id);
    if (!valid_token()) { $errors[] = 'Sesi tidak valid, silakan kirim ulang.'; }
    // Bila lolos, simpan lalu tampilkan notifikasi sukses
    if (!$errors) {
        $pengguna->simpan($d, $id);
        go('success', $id === null ? 'Pengguna berhasil ditambahkan.' : 'Pengguna berhasil diperbarui.');
    }
    $_SESSION['flash'] = ['error', implode(' ', $errors)];
}
$title = ($id === null ? 'Tambah' : 'Edit') . ' Pengguna';
$active = 'pengguna';
require __DIR__ . '/header.php';
?>
<?php /* Tampilan form dengan token CSRF */ ?>
<form method="post" class="card card-body shadow-sm col-lg-6">
  <input type="hidden" name="csrf" value="<?= e(token()) ?>">
  <label class="form-label" for="nama">Nama</label>
  <input class="form-control mb-3" id="nama" name="nama" maxlength="100" required value="<?= e($d['nama']) ?>">
  <label class="form-label" for="email">Email</label>
  <input class="form-control mb-3" type="email" id="email" name="email" maxlength="100" required value="<?= e($d['email']) ?>">
  <button class="btn btn-success">Simpan</button>
  <a class="btn btn-outline-secondary" href="index.php">Batal</a>
</form>
<?php require __DIR__ . '/footer.php';
