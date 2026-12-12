# Flowchart — PPDB SMK PGRI 2 Ponorogo

## Alur pendaftaran Calon Siswa

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka halaman PPDB]
    B --> C[Lihat informasi dan pilih jurusan]
    C --> D[Isi formulir pendaftaran]
    D --> D1[Opsional: unggah KK, rapor, ijazah/SKL]
    D1 --> E{Validasi data dan berkas di browser?}
    E -- Tidak --> F[Tampilkan pesan validasi]
    F --> D
    E -- Ya --> G[Tampilkan ringkasan konfirmasi]
    G --> H{Setuju mengirim data?}
    H -- Tidak --> D
    H -- Ya --> I[Kirim formulir ke PHP]
    I --> J{Validasi server berhasil?}
    J -- Tidak --> K[Simpan pesan kesalahan di sesi]
    K --> D
    J -- Ya --> L[Simpan dengan prepared statement ke MySQL]
    L --> M{Penyimpanan berhasil?}
    M -- NISN sudah terdaftar --> N[Tampilkan pesan NISN duplikat]
    N --> D
    M -- Gagal lainnya --> O[Tampilkan pesan gagal simpan]
    O --> D
    M -- Berhasil --> P[Simpan ringkasan hasil di sesi]
    P --> Q[Tampilkan bukti: nama, NISN, jurusan]
    Q --> S[Cetak atau simpan bukti sebagai PDF]
    Q --> T[Gunakan nomor PPDB dan NISN untuk cek status]
    S --> R([Selesai])
    T --> R
```

## Alur pengelolaan Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka halaman Admin]
    B --> C{Sudah login?}
    C -- Tidak --> D[Masukkan username dan kata sandi]
    D --> E{Password cocok?}
    E -- Tidak --> D
    E -- Ya --> F[Buat sesi Admin]
    C -- Ya --> G[Tampilkan dashboard dan statistik]
    F --> G
    G --> H{Pilih tindakan}
    H -- Cari, filter, atau ekspor --> I[Tampilkan daftar atau unduh CSV sesuai filter]
    I --> G
    H -- Detail --> J[Tampilkan data lengkap pendaftar]
    J --> K{Pilih tindakan}
    K -- Ubah status/catatan --> U[Simpan status verifikasi dan catatan]
    U --> G
    K -- Unduh dokumen --> V[Kirim berkas setelah validasi sesi Admin]
    V --> G
    K -- Hapus pendaftar --> L[Konfirmasi dan verifikasi token CSRF]
    L --> M{Token valid?}
    M -- Tidak --> N[Tolak permintaan]
    N --> G
    M -- Ya --> O[Hapus data pendaftar dari MySQL]
    O --> G
    H -- Kelola jalur --> W[Ubah keterangan, jadwal, biaya, visibilitas jalur]
    W --> G
    H -- Keluar --> P[Hapus sesi Admin]
    P --> Q([Selesai])
```

Alur Admin sesuai fitur dashboard: statistik 9 jurusan, pencarian, filter jurusan, detail pendaftar, hapus data dengan konfirmasi dan CSRF, serta logout.
