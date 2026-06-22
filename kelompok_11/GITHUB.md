# Sistem Informasi Penggajian PT MANU

## Deskripsi
Proyek Tugas Akhir Universitas Metamedia.Aplikasi web sistem informasi penggajian untuk PT MANU yang dibuat dengan PHP dan MySQL. Aplikasi ini membantu mengelola data karyawan, input penggajian, menghitung komponen gaji, menampilkan laporan, dan mencetak slip gaji.

## Teknologi yang Digunakan
- PHP
- MySQL
- HTML
- CSS
- JavaScript (dasar)
- XAMPP sebagai server lokal (Apache + MySQL)

## Fitur Utama
- Sistem login pengguna
- Input dan manajemen data karyawan
- Input penggajian otomatis dengan perhitungan gaji
- Perhitungan gaji pokok, tunjangan keluarga, dan gaji bersih
- Edit dan hapus data karyawan serta data penggajian
- Pencarian data karyawan dan data penggajian
- Cetak slip gaji karyawan
- Cetak laporan gaji bulanan
- Cetak laporan gaji tahunan
- Cetak laporan gaji tertinggi
- Export laporan gaji bulanan ke Excel

## Cara Menjalankan Aplikasi
1. Upload semua file proyek ke hosting PHP Anda menggunakan FTP atau file manager.
2. Import file `db.sql` ke database MySQL di hosting.
3. Sesuaikan koneksi database di `koneksi.php` dengan data hosting Anda:
   - Host: biasanya `localhost` atau nama server database dari provider.
   - Username: user database hosting.
   - Password: password database hosting.
   - Database: nama database yang sudah diimport.
4. Pastikan folder proyek berada di dalam `public_html` atau direktori root web hosting.
5. Akses aplikasi melalui browser menggunakan domain atau subdomain Anda, misalnya:
   - `https://domainanda.com/login.php`
6. Login dengan akun default:
   - Username: `admin`
   - Password: `admin123`

## Catatan
- Perhitungan tunjangan keluarga didasarkan pada jenis kelamin: 20% untuk laki-laki dan 10% untuk perempuan.
- Gaji bersih dihitung dari jumlah gaji pokok dan tunjangan.
- Pastikan file `db.sql` terimport dengan benar sebelum menjalankan aplikasi.