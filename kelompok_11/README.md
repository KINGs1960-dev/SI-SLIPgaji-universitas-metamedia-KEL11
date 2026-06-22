# Kelompok_11

Aplikasi sistem informasi penggajian untuk PT MANU menggunakan PHP dan MySQL.

## Fitur
- Login user
- Input data karyawan
- Input data penggajian otomatis
- Hitung gaji pokok, tunjangan keluarga, dan gaji bersih
- Edit dan hapus data
- Pencarian data karyawan dan penggajian
- Cetak slip gaji karyawan
- Cetak laporan gaji bulanan
- Cetak laporan gaji tahunan
- Cetak laporan gaji tertinggi
- Export Excel laporan gaji bulanan

## Struktur Database
- user
- karyawan
- gaji_pokok
- penggajian
- view `v_laporan_gaji`

## Cara Menjalankan
1. Import `db.sql` ke MySQL.
2. Pastikan `koneksi.php` menggunakan user MySQL `root` dengan password kosong.
3. Letakkan folder `kelompok_11` di dalam `htdocs` XAMPP.
4. Buka browser ke `http://localhost/pweb-4sia/kelompok_11/login.php`.
5. Login dengan username `admin` dan password `admin123`.

## Catatan
- Form input penggajian menghitung gaji pokok dari tabel `gaji_pokok`.
- Tunjangan keluarga dihitung 20% untuk laki-laki dan 10% untuk perempuan.
- Gaji bersih adalah jumlah gaji pokok dan tunjangan.
