<?php
/** Koneksi database (OOP): semua query lewat prepared statement. */
class Database
{
    // Pengaturan bawaan XAMPP (user root tanpa password)
    private string $host = 'localhost';
    private string $user = 'root';
    private string $pass = '';
    private string $nama = 'simaset_db';
    private mysqli $koneksi;

    /** Membuka koneksi saat objek dibuat. */
    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->koneksi = new mysqli($this->host, $this->user, $this->pass, $this->nama);
        $this->koneksi->set_charset('utf8mb4');
    }

    /** Menjalankan query; nilai input dikirim terpisah dari SQL (anti SQL injection). */
    public function query(string $sql, array $nilai = []): mysqli_stmt
    {
        $stmt = $this->koneksi->prepare($sql);
        if ($nilai) {
            $stmt->bind_param(str_repeat('s', count($nilai)), ...$nilai);
        }
        $stmt->execute();
        return $stmt;
    }

    /** Mengambil hasil SELECT sebagai array. */
    public function ambil(string $sql, array $nilai = []): array
    {
        return $this->query($sql, $nilai)->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
