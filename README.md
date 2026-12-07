# Tugas Pemrograman Berbasis Web — Pertemuan Minggu 10 (Materi 9: Session PHP)

## Identitas Mahasiswa

| Keterangan | Detail |
| --- | --- |
| **Nama** | Muhammad Handy Sebastian |
| **NIM** | A11.2025.16290 |
| **Kelas** | A11.43UG1 |
| **Mata Kuliah** | PEMROGRAMAN BERBASIS WEB |
| **Pertemuan** | Minggu 10 — Materi 9 Session (PHP) |

## Deskripsi Projek

Projek ini merupakan pengembangan lanjutan dari website **My Daily Journal** pada materi **9 - Session (PHP)** dengan menghubungkan proses autentikasi login ke database MySQL (`webdailyjournal`) serta menerapkan manajemen sesi (`$_SESSION`) untuk proteksi halaman admin dan fitur logout.

## Penugasan

1. **Database & Tabel User (`webdailyjournal`)**
   - Menggunakan database `webdailyjournal` dengan tabel `user` yang memiliki kolom `id` (`INT(11)`, `PRIMARY KEY`, `AUTO_INCREMENT`), `username` (`VARCHAR(50)`), `password` (`TEXT`), dan `foto` (`TEXT`).
   - Menambahkan akun awal `username = admin` dengan `password` terenkripsi MD5 dari `123456` (`e10adc3949ba59abbe56e057f20f883e`).
2. **Koneksi Database (`koneksi.php`)**
   - Mengonfigurasi koneksi `mysqli` ke database `webdailyjournal` dengan timezone `Asia/Jakarta` dan menonaktifkan output pesan berhasil agar tidak mengganggu tampilan maupun proses *redirect*.
3. **Autentikasi Login Dinamis & Session (`login.php`)**
   - Memulai sesi dengan `session_start()` dan menyertakan `koneksi.php`.
   - Mengarahkan otomatis ke `admin.php` apabila `$_SESSION['username']` sudah terdaftar.
   - Menghapus kredensial statis (*dummy*) dan perulangan `foreach`, lalu memvalidasi login menggunakan *prepared statements* SQL (`SELECT * FROM user WHERE username=? AND password=?`) dengan enkripsi `md5()`.
   - Menyimpan `$_SESSION['username']` dan mengarahkan ke `admin.php` jika data cocok, atau kembali ke `login.php` jika tidak cocok.
4. **Proteksi Halaman Admin (`admin.php`)**
   - Memanggil `session_start()` dan mengecek `isset($_SESSION['username'])`; apabila belum login, pengguna langsung diarahkan kembali ke `login.php`.
   - Menampilkan pesan `"Selamat Datang"` beserta username dari session serta tautan **Logout** menuju `logout.php`.
5. **Logout (`logout.php`)**
   - Memanggil `session_start()`, menghancurkan sesi menggunakan `session_destroy()`, dan mengarahkan kembali ke `login.php`.
