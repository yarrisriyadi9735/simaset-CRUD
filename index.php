<?php
// Halaman Beranda: ringkasan serta daftar pengguna dan produk
require __DIR__ . '/inc/fungsi.php';
// Hitung ringkasan untuk kartu Beranda
$total = ['pengguna' => $pengguna->jumlah(), 'produk' => $produk->jumlah(), 'stok' => $produk->totalStok()];
$title = 'Beranda';
$active = 'index';
require __DIR__ . '/inc/header.php';
?>
<div class="row g-3 mb-4">
<?php foreach (['pengguna' => ['Total Pengguna', 'success'], 'produk' => ['Total Produk', 'warning'], 'stok' => ['Total Stok', 'info']] as $key => [$label, $color]): ?>
  <div class="col-md-4"><div class="card card-body shadow-sm bg-<?= $color ?>-subtle border-<?= $color ?>"><?= $label ?><strong class="fs-2"><?= number_format((int) $total[$key], 0, ',', '.') ?></strong></div></div>
<?php endforeach; ?>
</div>
<section class="card card-body shadow-sm mb-4"><h2 class="h5 mb-3">Daftar Pengguna</h2>
<?php $data = $pengguna->semua(); require __DIR__ . '/inc/tabel_pengguna.php'; ?>
</section>
<section class="card card-body shadow-sm mb-4"><h2 class="h5 mb-3">Daftar Produk</h2>
<?php $data = $produk->semua(); require __DIR__ . '/inc/tabel_produk.php'; ?>
</section>
<?php require __DIR__ . '/inc/footer.php';
