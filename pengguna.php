<?php
// Halaman daftar pengguna: tambah, cari, lihat, edit, hapus
require __DIR__ . '/inc/fungsi.php';
$k = keyword();
// Ambil data sesuai kata kunci pencarian
$data = $pengguna->semua($k);
$empty = $k === '' ? 'Tidak ada data pengguna.' : 'Data tidak ditemukan.';
$title = 'Daftar Pengguna';
$active = 'pengguna';
require __DIR__ . '/inc/header.php';
echo '<section class="card card-body shadow-sm mb-4">';
require __DIR__ . '/inc/toolbar.php';
require __DIR__ . '/inc/tabel_pengguna.php';
echo '</section>';
require __DIR__ . '/inc/footer.php';
