# Use Case Diagram — PPDB SMK PGRI 2 Ponorogo

## Aktor dan interaksi

```mermaid
flowchart LR
    calon["👤 Calon Siswa"]
    admin["🛡️ Admin"]

    subgraph sistem["Sistem PPDB SMK PGRI 2 Ponorogo"]
        direction TB
        UC1([Melihat informasi PPDB])
        UC2([Melihat 9 pilihan jurusan])
        UC3([Mengisi formulir pendaftaran])
        UC4([Memvalidasi data pendaftaran])
        UC5([Melihat ringkasan konfirmasi])
        UC6([Mengirim pendaftaran])
        UC7([Melihat bukti pendaftaran])
        UC13([Mengunggah dokumen pendukung])
        UC14([Mencetak atau menyimpan bukti PDF])
        UC15([Mengecek status dengan nomor PPDB dan NISN])
        UC8([Masuk dan keluar sebagai Admin])
        UC9([Melihat dashboard dan statistik])
        UC10([Mencari dan memfilter pendaftar])
        UC11([Melihat detail pendaftar])
        UC12([Menghapus data pendaftar])
        UC16([Memperbarui status dan catatan])
        UC17([Mengunduh dokumen pendaftar])
        UC18([Mengekspor data CSV])
        UC19([Mengelola jadwal, biaya, dan jalur PPDB])
    end

    calon --- UC1
    calon --- UC2
    calon --- UC3
    calon --- UC5
    calon --- UC6
    calon --- UC7
    calon --- UC13
    calon --- UC14
    calon --- UC15

    admin --- UC8
    admin --- UC9
    admin --- UC10
    admin --- UC11
    admin --- UC12
    admin --- UC16
    admin --- UC17
    admin --- UC18
    admin --- UC19

    UC3 -. "include" .-> UC4
    UC6 -. "include" .-> UC4
    UC9 -. "akses setelah login" .-> UC8
    UC10 -. "pilih pendaftar" .-> UC11
    UC11 -. "aksi dengan konfirmasi" .-> UC12

    classDef actor fill:#e9efe8,stroke:#183b32,color:#183b32,stroke-width:2px;
    classDef usecase fill:#fffaf0,stroke:#a96f47,color:#26332b,stroke-width:1.5px;
    class calon,admin actor;
    class UC1,UC2,UC3,UC4,UC5,UC6,UC7,UC8,UC9,UC10,UC11,UC12,UC13,UC14,UC15,UC16,UC17,UC18,UC19 usecase;
```

## Pilihan jurusan

Desain Komunikasi Visual (DKV), Rekayasa Perangkat Lunak (RPL), Teknik Alat Berat (TAB), Teknik Bodi Kendaraan Ringan (TBKR), Teknik Kendaraan Ringan (TKR), Teknik Komputer dan Jaringan (TKJ), Teknik Pemesinan (TP / TPM), Teknik Pengelasan (TPL), dan Teknik Sepeda Motor (TSM).

Validasi data dilakukan di browser dan di PHP. Pengiriman menyimpan pendaftaran ke MySQL menggunakan prepared statement; NISN harus unik. Pengelolaan data Admin memerlukan sesi login dan token CSRF untuk aksi hapus.
