<?php
/** Kelas untuk tabel produk. */
class Produk extends Model
{
    protected string $tabel = 'produk';
    protected string $kunci = 'id_produk';
    protected array $kolomCari = ['nama_produk'];

    /** Validasi nama produk, harga, dan stok. */
    public function validasi(array $d, ?int $id = null): array
    {
        $pesan = [];
        if ($d['nama_produk'] === '' || mb_strlen($d['nama_produk']) > 100) {
            $pesan[] = 'Nama produk wajib diisi, maksimal 100 karakter.';
        }
        foreach (['harga' => 'Harga', 'stok' => 'Stok'] as $kunci => $label) {
            if (!preg_match('/^\d{1,10}$/D', (string) $d[$kunci]) || (int) $d[$kunci] > 2147483647) {
                $pesan[] = "$label harus angka bulat 0 sampai 2147483647.";
            }
        }
        return $pesan;
    }

    /** INSERT atau UPDATE data produk. */
    public function simpan(array $d, ?int $id = null): void
    {
        $nilai = [$d['nama_produk'], (int) $d['harga'], (int) $d['stok']];
        if ($id === null) {
            $this->db->query('INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)', $nilai);
        } else {
            $this->db->query('UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?', array_merge($nilai, [$id]));
        }
    }

    /** Menjumlahkan seluruh stok untuk Beranda. */
    public function totalStok(): int
    {
        return (int) $this->db->ambil('SELECT COALESCE(SUM(stok), 0) AS n FROM produk')[0]['n'];
    }
}
