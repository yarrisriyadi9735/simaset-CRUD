<?php
/** Kelas induk: proses yang sama untuk semua tabel (pewarisan). */
abstract class Model
{
    protected Database $db;
    protected string $tabel;
    protected string $kunci;
    protected array $kolomCari;

    /** Menerima objek Database. */
    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** Membaca semua data; bila ada kata kunci, data disaring. */
    public function semua(string $kata = ''): array
    {
        $sql = "SELECT * FROM {$this->tabel}";
        $nilai = [];
        if ($kata !== '') {
            $syarat = array_map(fn ($kolom) => "$kolom LIKE ?", $this->kolomCari);
            $sql .= ' WHERE ' . implode(' OR ', $syarat);
            $nilai = array_fill(0, count($this->kolomCari), '%' . addcslashes($kata, '%_\\') . '%');
        }
        return $this->db->ambil($sql . " ORDER BY {$this->kunci}", $nilai);
    }

    /** Mencari satu data berdasarkan ID; null bila tidak ada. */
    public function cari(int $id): ?array
    {
        return $this->db->ambil("SELECT * FROM {$this->tabel} WHERE {$this->kunci} = ?", [$id])[0] ?? null;
    }

    /** Menghapus data; true bila ada baris yang terhapus. */
    public function hapus(int $id): bool
    {
        return $this->db->query("DELETE FROM {$this->tabel} WHERE {$this->kunci} = ?", [$id])->affected_rows > 0;
    }

    /** Menghitung jumlah data. */
    public function jumlah(): int
    {
        return (int) $this->db->ambil("SELECT COUNT(*) AS n FROM {$this->tabel}")[0]['n'];
    }

    /** Memeriksa input; mengembalikan daftar pesan kesalahan (polimorfisme). */
    abstract public function validasi(array $d, ?int $id = null): array;

    /** Menambah data (id null) atau mengubah data. */
    abstract public function simpan(array $d, ?int $id = null): void;
}
