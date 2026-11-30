# Tutorial SIMLAB di PC Lain

Panduan ini menjelaskan cara memindahkan SIMLAB dari PC ini ke PC Windows lain, lalu menjalankannya. Langkah pemindahan database di bawah mempertahankan akun pengguna dan kondisi database saat ini yang sudah dibersihkan. Jangan gunakan `database/seed.sql` untuk pemindahan ini karena file tersebut mengisi data contoh.

## 1. Persiapan di PC tujuan

Pasang:

- XAMPP untuk MySQL/MariaDB.
- PHP **8.3 atau lebih baru**. Dependensi yang terkunci di `composer.lock` saat ini memerlukan PHP 8.3; PHP Apache XAMPP 8.0 yang ada di PC sumber tidak cukup.
- Composer.

Pastikan PHP CLI yang dipakai adalah PHP 8.3+:

```powershell
php -v
php -m
```

Pastikan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `dom`, `xml`, `zip`, `gd`, dan `openssl` tersedia. `curl` juga disarankan untuk Composer. Jika perintah `php` belum menunjuk ke PHP 8.3, gunakan path lengkap ke `php.exe` versi 8.3 atau atur `PATH` terlebih dahulu.

## 2. Pindahkan file aplikasi dan database

1. Salin folder proyek ke `C:\xampp\htdocs\simlab`.
2. Di PC sumber, buka `http://localhost/phpmyadmin`.
3. Pilih database `simlab` → **Export** → metode **Quick** → format **SQL** → **Export**. Simpan file hasil ekspor, misalnya `simlab.sql`.
4. Pindahkan file SQL tersebut ke PC tujuan. File ini membawa struktur tabel dan akun pengguna yang ada.
5. Di phpMyAdmin PC tujuan, buat database bernama `simlab`, lalu pilih **Import** dan unggah `simlab.sql`.

Jangan mengimpor `database/seed.sql` setelah mengimpor file tersebut: seed akan menambahkan data demonstrasi lagi. Jika tidak ada file ekspor database, `database/schema.sql` dapat membuat struktur kosong, tetapi tidak membuat akun untuk login.

## 3. Pasang dependensi dan atur konfigurasi

Buka PowerShell, lalu jalankan:

```powershell
cd C:\xampp\htdocs\simlab
composer install
```

Pastikan `config/config.php` tersedia. Jika membuatnya dari `config/config.example.php`, sesuaikan bagian `db` dengan MySQL pada PC tujuan:

```php
'host' => '127.0.0.1',
'port' => '3306',
'name' => 'simlab',
'user' => 'root',
'pass' => '',
```

Sesuaikan `user` dan `pass` jika MySQL di PC tujuan menggunakan kredensial berbeda. Untuk menjalankan secara lokal, set URL aplikasi ke:

```php
'url' => 'http://127.0.0.1:8000',
```

Jangan membagikan `config/config.php` jika file tersebut berisi kredensial database.

## 4. Jalankan aplikasi di PC tujuan

1. Buka XAMPP Control Panel dan nyalakan **MySQL**.
2. Di PowerShell, dari folder proyek, jalankan:

```powershell
php -S 127.0.0.1:8000 -t public public/router.php
```

3. Biarkan jendela PowerShell tetap terbuka, lalu buka:

   `http://127.0.0.1:8000/login`

4. Masuk menggunakan akun yang dipertahankan dari database ekspor. Password tidak berubah saat database dipindahkan; gunakan password yang berlaku saat ini. Segera ganti password sementara setelah login.

Untuk menghentikan server PHP, tekan `Ctrl+C` di jendela PowerShell. MySQL dapat dihentikan dari XAMPP Control Panel.

## 5. Akses dari PC lain di jaringan lokal

Jika yang dimaksud adalah PC lain mengakses satu server SIMLAB:

1. Jalankan aplikasi pada PC server yang akan selalu menyala.
2. Cari alamat IP PC server dengan `ipconfig`.
3. Ubah `app.url` pada `config/config.php` menjadi `http://ALAMAT-IP-SERVER:8000`.
4. Jalankan server agar menerima koneksi jaringan lokal:

```powershell
php -S 0.0.0.0:8000 -t public public/router.php
```

5. Izinkan koneksi masuk TCP port `8000` hanya pada profil **Private** di Windows Firewall.
6. Dari PC lain pada jaringan yang sama, buka `http://ALAMAT-IP-SERVER:8000/login`.

Untuk akses jaringan, jalankan MySQL hanya pada PC server dan **jangan membuka port MySQL 3306 ke jaringan**. Server PHP bawaan ini ditujukan untuk pemakaian lokal atau uji coba jaringan; bukan untuk dipublikasikan langsung ke internet.

## 6. Alur penggunaan singkat

Setelah login sebagai admin:

1. Buat data **Ruangan** terlebih dahulu.
2. Tambahkan **Inventaris Perangkat** dan pilih ruangannya.
3. Tambahkan **Software** atau **Sparepart** bila diperlukan.
4. Gunakan menu **Laporan Kerusakan** untuk mencatat masalah dan **Pemeliharaan** untuk jadwal maupun tindakan perbaikan.
5. Gunakan menu **Booking Lab**, **Mutasi**, dan **Laporan PDF/Excel** sesuai kebutuhan.
6. Tambahkan akun staf melalui menu **Pengguna** dan berikan peran yang sesuai. Hindari memakai satu akun admin bersama-sama.

Ekspor database secara berkala dari phpMyAdmin untuk membuat cadangan. Catatan perubahan lokal ada di [PERUBAHAN.md](./PERUBAHAN.md).
