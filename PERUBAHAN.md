# Perubahan SIMLAB

Berikut perubahan yang dilakukan agar aplikasi dapat dijalankan secara lokal:

| File/folder | Perubahan |
|---|---|
| `public/.htaccess` | Menghapus aturan yang tanpa sengaja memblokir semua file PHP di folder `public`, sehingga halaman sebelumnya menampilkan 403. |
| `public/router.php` | Menambahkan router untuk PHP built-in server. File statis tetap disajikan langsung, sedangkan rute aplikasi diteruskan ke `index.php`. |
| `config/config.php` | Mengubah URL aplikasi lokal menjadi `http://127.0.0.1:8000` agar tautan dan aset sesuai dengan server yang dijalankan. |
| `composer.json` | Memperbarui batas versi Dompdf dari `^2.0` ke `^3.1`; Composer memblokir versi sebelumnya karena advisori keamanan. |
| `composer.lock` | Dibuat Composer saat memasang dan mengunci versi dependensi proyek. |
| `vendor/` | Dependensi PHP proyek dipasang melalui Composer. |
| `app/Views/layout/main.php` | Menambahkan responsivitas konten, tabel, header, dan menu samping yang dapat ditutup di layar kecil. |
| `app/Views/layout/auth.php` | Menyesuaikan kartu login agar memiliki jarak tepi dan ukuran teks yang nyaman di ponsel. |
| `app/Views/layout/public.php` | Membuat navigasi dan media pada halaman publik menyesuaikan lebar layar. |
| Database `simlab` | Menghapus seluruh data selain akun pengguna; 4 akun tetap dipertahankan. |
| `tutorial.md` | Menjelaskan pemindahan aplikasi dan database, menjalankan lokal, serta akses dari PC lain di jaringan lokal. |

Server lokal dijalankan dengan PHP 8.3 dan dapat dibuka di `http://127.0.0.1:8000/login`. Apache XAMPP yang sudah aktif di port 80 menggunakan PHP 8.0, sehingga tidak dipakai untuk menjalankan aplikasi ini.

Responsivitas halaman login dan laporan publik diperiksa pada lebar 320 px, 375 px, dan 1280 px; tidak ditemukan scroll horizontal.
