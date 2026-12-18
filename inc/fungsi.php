<?php
declare(strict_types=1);
// Sesi aman: cookie tidak bisa dibaca JavaScript
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
session_start();
ini_set('display_errors', '0');
// Header keamanan
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
// Tangani kesalahan server dengan pesan ramah
set_exception_handler(function (Throwable $ex): void {
    error_log((string) $ex);
    http_response_code(500);
    $msg = 'Terjadi kesalahan server. Pastikan MySQL di XAMPP aktif dan database.sql sudah diimpor.';
    exit('<meta charset="utf-8"><p>' . $msg . '</p>'
        . '<script src="assets/js/sweetalert2.all.min.js"></script>'
        . '<script>Swal.fire("Gagal", "' . $msg . '", "error");</script>');
});
// Memuat class dan membuat objek
require __DIR__ . '/../koneksi.php';
require __DIR__ . '/Model.php';
require __DIR__ . '/Pengguna.php';
require __DIR__ . '/Produk.php';
$db = new Database();
$pengguna = new Pengguna($db);
$produk = new Produk($db);

// Amankan teks sebelum ditampilkan (anti XSS)
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
// Membuat token CSRF
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
// Mencocokkan token CSRF dari form
function valid_token(): bool { return hash_equals(token(), input('csrf')); }
// Membaca dan membersihkan input POST
function input(string $k): string {
    $v = $_POST[$k] ?? '';
    return is_string($v) ? trim(strip_tags((string) preg_replace('/[\x00-\x1F\x7F]/', '', $v))) : '';
}
// Membaca kata kunci pencarian
function keyword(): string {
    $v = $_GET['q'] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, 100) : '';
}
// Simpan notifikasi lalu kembali ke Beranda
function go(string $type, string $msg): void {
    $_SESSION['flash'] = [$type, $msg];
    header('Location: index.php');
    exit;
}
// Tombol Lihat, Edit, dan Hapus tiap baris
function actions(string $table, int $id, array $detail): void { ?>
    <td class="text-end text-nowrap">
        <button type="button" class="btn btn-sm btn-outline-primary view" data-detail="<?= e(json_encode($detail)) ?>">Lihat</button>
        <a class="btn btn-sm btn-warning" href="update_<?= e($table) ?>.php?id=<?= $id ?>">Edit</a>
        <form method="post" action="delete.php" class="d-inline delete">
            <input type="hidden" name="csrf" value="<?= e(token()) ?>">
            <input type="hidden" name="table" value="<?= e($table) ?>">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
    </td>
<?php }
