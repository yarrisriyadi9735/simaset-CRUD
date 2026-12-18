<?php
// Edit pengguna berdasarkan ID di URL
require __DIR__ . '/inc/fungsi.php';
$id = (int) (is_string($_GET['id'] ?? null) ? $_GET['id'] : 0);
require __DIR__ . '/inc/form_pengguna.php';
