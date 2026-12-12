# PPDB SMK PGRI 2 Ponorogo

Aplikasi Penerimaan Peserta Didik Baru berbasis PHP Native, MySQL, Bootstrap, dan JavaScript. Aplikasi memiliki halaman informasi, formulir pendaftaran dengan validasi dua sisi dan konfirmasi data, bukti pendaftaran, serta area admin untuk mencari, memfilter, melihat, dan menghapus data pendaftar.

Beranda memuat sembilan program keahlian dengan ilustrasi per jurusan, informasi jalur pendaftaran, dokumen persyaratan, perlengkapan siswa, alur pendaftaran, brosur digital, informasi penting, dan kontak sekolah. Logo header memakai logo sekolah. Tampilan memakai animasi gerak lembut saat konten masuk layar serta kartu jurusan interaktif. Admin dapat memperbarui jalur, jadwal, dan biaya yang tampil di beranda.

## Menjalankan dengan XAMPP

1. Folder project ini ada di `C:\xamppano\htdocs\PPDB_ardhiano`. Pastikan Apache XAMPP menggunakan folder `C:\xamppano\htdocs` sebagai document root, atau salin folder ke document root XAMPP yang Anda gunakan.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih **Import**, lalu impor satu file `database/db_ppdb.sql`.
   File ini membuat skema lengkap untuk instalasi baru. Jika database lama sudah ada, file yang sama menambahkan kolom/indeks yang diperlukan dan memberi nomor PPDB pada pendaftar lama tanpa menghapus datanya.
4. Jika MySQL memakai pengaturan standar XAMPP, koneksi sudah siap: host `localhost`, pengguna `root`, tanpa kata sandi. Jika berbeda, ubah konstanta di `config.php`.
5. Buka `http://localhost/PPDB_ardhiano/`.
6. Buat akun administrator pertama lewat `http://localhost/PPDB_ardhiano/admin/setup.php`. Akun setup hanya tersedia ketika tabel admin masih kosong; sesudah admin dibuat, URL itu otomatis mengarahkan ke halaman login.

## Halaman aplikasi

- `/` — beranda PPDB.
- `/daftar.php` — formulir pendaftaran.
- `/hasil.php` — bukti berhasil setelah data tersimpan.
- `/cek-status.php` — cek status menggunakan nomor pendaftaran dan NISN.
- `/admin/login.php` — login administrator.
- `/admin/` — dashboard, statistik jurusan/status, pencarian, filter, dan ekspor CSV.
- `/admin/detail.php?id=ID` — rincian pendaftar, berkas, pembaruan status/catatan, dan opsi penghapusan.
- `/admin/jalur.php` — kelola nama jalur, keterangan, jadwal, biaya, dan visibilitas di beranda.

## Keamanan dan validasi

- Semua input pendaftaran divalidasi kembali di PHP; NISN 10 digit dan unik, nomor HP 8–15 digit, tanggal tidak boleh di masa depan, dan pilihan jurusan dibatasi ke DKV, RPL, TAB, TBKR, TKR, TKJ, TP/TPM (kode tersimpan `TPM`), TPL, atau TSM.
- Unggahan KK, rapor, dan ijazah/SKL bersifat opsional; hanya PDF/JPG/PNG maksimal 2 MB per berkas. File disimpan dengan nama acak di `storage/uploads` dan unduhan memerlukan login admin.
- Nomor pendaftaran berformat `PPDB-00000001`; pendaftar dapat mengecek status dengan nomor tersebut dan NISN.
- Penyimpanan, autentikasi, filter, detail, dan hapus menggunakan prepared statement MySQLi.
- Kata sandi admin disimpan menggunakan `password_hash()` dan diperiksa dengan `password_verify()`.
- Halaman admin memerlukan sesi login. Formulir yang mengubah data dilindungi token CSRF; hapus juga meminta konfirmasi. Ekspor CSV mengikuti filter yang sedang dipakai di dashboard.
- Ubah kata sandi database XAMPP melalui `config.php` bila perlu. Untuk penggunaan di luar komputer lokal, gunakan HTTPS, cookie sesi aman, dan pengelolaan kredensial yang sesuai.

## Diagram dan pemeriksaan

Diagram Use Case, Activity, dan Flowchart ada di [`docs/diagram.md`](docs/diagram.md). Daftar skenario pemeriksaan ada di [`docs/pengujian.md`](docs/pengujian.md).

Bootstrap CSS/JS dan Google Fonts dimuat melalui CDN. Aplikasi tetap memperoleh styling inti dari `assets/css/style.css`, tetapi komponen Bootstrap modal dan menu responsif memerlukan CDN tersedia.
