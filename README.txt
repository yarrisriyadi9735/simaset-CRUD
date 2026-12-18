SIMASET - cara menjalankan (XAMPP)
1. Salin folder simaset ke C:\xampp\htdocs\
2. Start Apache dan MySQL
3. http://localhost/phpmyadmin -> Import -> database.sql
4. Buka http://localhost/simaset/

Letak berkas
koneksi.php          : class Database (koneksi)
assets/              : Bootstrap 5, SweetAlert2, CSS dan JavaScript
create_*, update_*   : tambah dan edit data
delete.php           : hapus data
pengguna.php, produk.php : daftar dan pencarian
inc/                 : fungsi bantu (prepared statements, CSRF), form, tabel
inc/Model.php, Pengguna.php, Produk.php : class (OOP)
tests/uji_unit.php   : pengujian unit
dokumentasi/Class_Diagram.png : class diagram (Database, Model, Pengguna, Produk)
