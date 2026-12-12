# Skenario pemeriksaan aplikasi

| No. | Skenario | Hasil yang diharapkan |
|---:|---|---|
| 1 | Buka halaman utama | Informasi PPDB, sembilan jurusan, menu jalur, brosur, persyaratan, alur, dan kontak tampil. |
| 2 | Buka formulir dan pilih jurusan | Formulir lengkap tampil; kesembilan pilihan jurusan dapat dipilih. |
| 3 | Kirim formulir kosong | Browser menahan pengiriman dan meminta isian wajib. |
| 4 | Isi NISN selain 10 angka | Browser/server menolak dan menampilkan kesalahan. |
| 5 | Isi nomor HP huruf atau terlalu pendek | Validasi menolak nilai yang tidak sesuai. |
| 6 | Lengkapi formulir valid | Modal ringkasan data tampil sebelum penyimpanan. |
| 7 | Kembali dari konfirmasi | Modal tertutup dan isian dapat diperbaiki. |
| 8 | Konfirmasi data valid | Baris pendaftaran tersimpan pada `db_ppdb.pendaftaran`; bukti nama, NISN, jurusan tampil. |
| 9 | Kirim NISN yang sama lagi | Duplikasi ditolak dengan pesan yang sesuai. |
| 10 | Buat admin pertama dan login | Admin masuk ke dashboard; pengunjung tanpa sesi diarahkan ke login. |
| 11 | Cari nama/NISN/sekolah dan filter jurusan | Daftar terfilter sesuai kriteria; reset mengembalikan daftar. |
| 12 | Buka detail lalu hapus data | Detail cocok dengan pendaftar; penghapusan meminta konfirmasi dan memperbarui daftar. |
| 13 | Periksa tampilan di ponsel | Navigasi, formulir, konfirmasi, dan tabel dapat digunakan pada layar kecil. |
| 14 | Unggah dokumen sesuai jenis dan ukuran | Berkas PDF/JPG/PNG maks. 2 MB tersimpan; tipe/ukuran lain ditolak. |
| 15 | Cek status dengan nomor PPDB dan NISN | Status terbaru serta catatan admin (jika ada) tampil tanpa membocorkan biodata lain. |
| 16 | Ubah status dan catatan dari detail admin | Status tersimpan dan terlihat saat calon siswa mengecek status. |
| 17 | Cetak atau simpan bukti pendaftaran ke PDF | Dialog cetak terbuka dengan nomor, nama, NISN, jurusan, dan status. |
| 18 | Ekspor CSV dengan filter | File CSV terunduh dan berisi pendaftar sesuai pencarian/filter aktif. |
| 19 | Ubah jadwal atau biaya pada menu kelola jalur | Beranda menampilkan konten jalur yang disimpan oleh admin. |

Event demonstrasi JavaScript: klik tombol (konfirmasi), perubahan dropdown (`change`), pengetikan nama (`input`), validasi form (`submit`), dan tombol Enter pada nama (`keyup`).
