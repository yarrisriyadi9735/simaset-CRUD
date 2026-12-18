<?php
// Tombol tambah dan kolom pencarian
$active = $active ?? ''; $k = $k ?? ''; ?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
  <a class="btn btn-success" href="create_<?= e($active) ?>.php">+ Tambah <?= e(ucfirst($active)) ?></a>
<?php /* Form pencarian (GET) */ ?>
  <form class="d-flex gap-2" method="get" role="search">
    <input type="search" name="q" class="form-control" maxlength="100" value="<?= e($k) ?>" placeholder="Cari <?= e($active) ?>..." aria-label="Cari <?= e($active) ?>">
    <button class="btn btn-primary">Cari</button>
    <?php if ($k !== ''): ?><a class="btn btn-outline-secondary" href="<?= e($active) ?>.php">Reset</a><?php endif; ?>
  </form>
</div>
<?php if ($k !== ''): ?><p class="text-muted">Ditemukan <?= count($data ?? []) ?> data untuk “<?= e($k) ?>”.</p><?php endif; ?>
