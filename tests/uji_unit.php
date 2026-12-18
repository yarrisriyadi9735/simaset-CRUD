<?php
// Pengujian unit method validasi(). Jalankan: C:\xampp\php\php.exe tests\uji_unit.php
require __DIR__ . '/../koneksi.php';
require __DIR__ . '/../inc/Model.php';
require __DIR__ . '/../inc/Pengguna.php';
require __DIR__ . '/../inc/Produk.php';
$db = new Database();
$p = new Pengguna($db);
$b = new Produk($db);
// Format: [nama uji, hasil validasi, apakah seharusnya lolos]
$kasus = [
    ['Pengguna valid', $p->validasi(['nama' => 'Wawan', 'email' => 'unit@ipwija.ac.id']), true],
    ['Nama kosong', $p->validasi(['nama' => '', 'email' => 'unit@ipwija.ac.id']), false],
    ['Email salah', $p->validasi(['nama' => 'Wawan', 'email' => 'Wawan@ipwija']), false],
    ['Produk valid', $b->validasi(['nama_produk' => 'Laptop', 'harga' => '10000', 'stok' => '5']), true],
    ['Harga teks', $b->validasi(['nama_produk' => 'Laptop', 'harga' => 'Sepuluh', 'stok' => '5']), false],
    ['Stok negatif', $b->validasi(['nama_produk' => 'Laptop', 'harga' => '10000', 'stok' => '-1']), false],
];
// Uji simpan, cari, ubah, dan hapus; data uji dihapus lagi di akhir
foreach ([
    ['Pengguna', $p, ['nama' => 'Uji Unit', 'email' => 'uji.unit@example.com'], 'nama', 'id_pengguna'],
    ['Produk', $b, ['nama_produk' => 'Uji Unit', 'harga' => '1000', 'stok' => '1'], 'nama_produk', 'id_produk'],
] as [$label, $model, $data, $kolom, $kunci]) {
    $model->simpan($data);
    $hasil = $model->semua('Uji Unit');
    $kasus[] = ["$label simpan dan cari", $hasil ? [] : ['kosong'], true];
    $id = (int) ($hasil[0][$kunci] ?? 0);
    $model->simpan(array_merge($data, [$kolom => 'Uji Ubah']), $id);
    $kasus[] = ["$label ubah", ($model->cari($id)[$kolom] ?? '') === 'Uji Ubah' ? [] : ['beda'], true];
    $kasus[] = ["$label hapus", $model->hapus($id) && $model->cari($id) === null ? [] : ['masih ada'], true];
}
// Bandingkan hasil dengan harapan
foreach ($kasus as [$nama, $pesan, $lolos]) {
    echo ((!$pesan) === $lolos ? 'LULUS' : 'GAGAL') . " - $nama" . PHP_EOL;
}
