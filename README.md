# Aplikasi Voting Kakang Senduk Ponorogo

Aplikasi PHP Native + MySQL sesuai jobsheet proyek praktik web development.

## Kebutuhan
- XAMPP (Apache dan MySQL)
- PHP 8.0+ direkomendasikan
- Browser modern
- Koneksi internet untuk CDN Bootstrap dan Chart.js

## Instalasi di XAMPP
1. Ekstrak folder `voting-kakang-senduk` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql`, lalu jalankan import.
5. Pastikan pengaturan database di `config/koneksi.php` sesuai dengan komputer Anda (default XAMPP: user `root`, password kosong).
6. Buka `http://localhost/voting-kakang-senduk/`.

## Akun administrator awal
- Email: `admin@voting.local`
- Password: `password`

Segera ubah password admin setelah login. Untuk mengubah password, buat hash baru menggunakan PHP `password_hash()` lalu perbarui kolom `users.password`.

## Alur penggunaan
1. Login admin.
2. Buka menu **Periode Voting**, atur tanggal mulai dan selesai, lalu pilih status Aktif.
3. Tambahkan kontestan Kakang dan Senduk melalui menu **Data Kontestan**.
4. Pemilih membuat akun melalui menu Daftar.
5. Pemilih login, membuka daftar kontestan, lalu memilih **Dukung Kontestan Ini**.
6. Setiap akun hanya dapat memilih satu Kakang dan satu Senduk. Suara yang sudah masuk tidak dapat diubah.
7. Klasemen tersedia untuk publik pada menu **Klasemen**.

## Struktur penting
- `config/` koneksi database dan helper
- `admin/` halaman administrator
- `auth/` registrasi, login, logout
- `pages/` halaman publik, detail, klasemen
- `proses/` proses voting
- `assets/` CSS, JavaScript, gambar
- `uploads/` foto kontestan
- `database.sql` struktur database dan akun admin awal

## Catatan keamanan dan pengembangan
- Password pemilih diproses dengan `password_hash()` dan `password_verify()`.
- Query menggunakan PDO prepared statements.
- Voting menggunakan transaksi database dan UNIQUE KEY `(user_id, kategori)` untuk mencegah voting ganda pada kategori yang sama.
- Form POST dilindungi token CSRF.
- Upload foto memeriksa MIME type dan ukuran file.
- Untuk penggunaan publik/produksi, aktifkan HTTPS, atur kredensial database yang kuat, tambahkan pembatasan percobaan login, audit log admin, dan backup database berkala.
- Hasil klasemen di halaman publik menampilkan jumlah suara aktual. Jangan gunakan data simulasi untuk hasil resmi.
