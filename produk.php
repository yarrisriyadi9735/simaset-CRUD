<?php
// Halaman daftar produk: tambah, cari, lihat, edit, hapus
require __DIR__ . '/inc/fungsi.php';
$k = keyword();
// Ambil data sesuai kata kunci pencarian
$data = $produk->semua($k);
$empty = $k === '' ? 'Tidak ada data produk.' : 'Data tidak ditemukan.';
$title = 'Daftar Produk';
$active = 'produk';
require __DIR__ . '/inc/header.php';
echo '<section class="card card-body shadow-sm mb-4">';
require __DIR__ . '/inc/toolbar.php';
require __DIR__ . '/inc/tabel_produk.php';
echo '</section>';
require __DIR__ . '/inc/footer.php';
