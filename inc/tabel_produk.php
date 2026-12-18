<?php
// Menampilkan tabel produk
$data = $data ?? []; ?>
<div class="table-responsive"><table class="table table-hover stack align-middle mb-0">
<thead class="table-primary"><tr><th>ID</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
<?php /* Satu baris per produk, harga diformat rupiah */ ?>
<?php foreach ($data as $r): $harga = 'Rp ' . number_format((int) $r['harga'], 0, ',', '.'); ?>
  <tr><td data-label="ID"><?= (int) $r['id_produk'] ?></td><td data-label="Nama Produk"><?= e($r['nama_produk']) ?></td><td data-label="Harga" class="text-nowrap"><?= $harga ?></td><td data-label="Stok"><?= (int) $r['stok'] ?></td>
  <?php actions('produk', (int) $r['id_produk'], ['ID' => $r['id_produk'], 'Nama Produk' => $r['nama_produk'], 'Harga' => $harga, 'Stok' => $r['stok']]); ?></tr>
<?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="5" class="text-center text-muted py-4"><?= e($empty ?? 'Tidak ada data produk.') ?></td></tr><?php endif; ?>
</tbody></table></div>
