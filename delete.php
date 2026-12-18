<?php
// Proses hapus: hanya menerima POST bertoken CSRF
require __DIR__ . '/inc/fungsi.php';
// Daftar tabel yang diizinkan beserta objeknya
$model = ['pengguna' => $pengguna, 'produk' => $produk];
$table = input('table');
$id = (int) input('id');
// Tolak permintaan yang tidak sah
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !valid_token() || !isset($model[$table]) || $id < 1) {
    go('error', 'Permintaan hapus tidak valid.');
}
// Hapus data lalu beri notifikasi
if (!$model[$table]->hapus($id)) { go('error', 'Data tidak ditemukan.'); }
go('success', 'Data berhasil dihapus.');
