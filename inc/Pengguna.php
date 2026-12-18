<?php
/** Kelas untuk tabel pengguna. */
class Pengguna extends Model
{
    protected string $tabel = 'pengguna';
    protected string $kunci = 'id_pengguna';
    protected array $kolomCari = ['nama', 'email'];

    /** Validasi nama, format email, dan email ganda. */
    public function validasi(array $d, ?int $id = null): array
    {
        $pesan = [];
        if ($d['nama'] === '' || mb_strlen($d['nama']) > 100) {
            $pesan[] = 'Nama wajib diisi, maksimal 100 karakter.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) {
            $pesan[] = 'Format email tidak valid.';
        } elseif ($this->db->ambil('SELECT 1 FROM pengguna WHERE email = ? AND id_pengguna <> ?', [$d['email'], $id ?? 0])) {
            $pesan[] = 'Email sudah digunakan.';
        }
        return $pesan;
    }

    /** INSERT atau UPDATE data pengguna. */
    public function simpan(array $d, ?int $id = null): void
    {
        if ($id === null) {
            $this->db->query('INSERT INTO pengguna (nama, email) VALUES (?, ?)', [$d['nama'], $d['email']]);
        } else {
            $this->db->query('UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?', [$d['nama'], $d['email'], $id]);
        }
    }
}
