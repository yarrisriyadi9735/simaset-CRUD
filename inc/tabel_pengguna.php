<?php
// Menampilkan tabel pengguna
$data = $data ?? []; ?>
<div class="table-responsive"><table class="table table-hover stack align-middle mb-0">
<thead class="table-primary"><tr><th>ID</th><th>Nama</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
<?php /* Satu baris per pengguna, output di-escape */ ?>
<?php foreach ($data as $r): ?>
  <tr><td data-label="ID"><?= (int) $r['id_pengguna'] ?></td><td data-label="Nama"><?= e($r['nama']) ?></td><td data-label="Email"><?= e($r['email']) ?></td>
  <?php actions('pengguna', (int) $r['id_pengguna'], ['ID' => $r['id_pengguna'], 'Nama' => $r['nama'], 'Email' => $r['email']]); ?></tr>
<?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="4" class="text-center text-muted py-4"><?= e($empty ?? 'Tidak ada data pengguna.') ?></td></tr><?php endif; ?>
</tbody></table></div>
