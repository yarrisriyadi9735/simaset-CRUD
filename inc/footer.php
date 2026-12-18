<?php
// Bagian bawah: library JavaScript dan notifikasi SweetAlert2
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); ?>
</main>
<?php /* Memuat Bootstrap, SweetAlert2, dan skrip aplikasi */ ?>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/sweetalert2.all.min.js"></script>
<script src="assets/js/app.js"></script>
<?php /* Notifikasi satu kali (sukses atau gagal) */ ?>
<?php if ($flash): ?>
<script>
Swal.fire(<?= json_encode(['icon' => $flash[0], 'title' => $flash[0] === 'success' ? 'Berhasil' : 'Gagal', 'text' => $flash[1]], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
</script>
<?php endif; ?>
</body>
</html>
