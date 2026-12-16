# Website TK Pembina — HTML, CSS, PHP, JavaScript

Website sekolah dengan halaman pengunjung dan halaman Operator. Data disimpan di MySQL dan tampilan mengikuti desain. Animasi mengikuti desain dan ditulis dengan CSS murni (tanpa library JavaScript tambahan); hanya huruf Google Fonts yang butuh internet. Semua animasi ada di `assets/css/anim.css` dan otomatis mati bila perangkat meminta gerakan dikurangi. Untuk mematikan animasi sepenuhnya, hapus baris `anim.css` di `includes/header.php`.

## Kebutuhan
- PHP 8.1 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, dan `fileinfo` (sudah aktif di XAMPP dan Laragon)
- MySQL atau MariaDB, dan Apache (XAMPP / Laragon / hosting biasa)

## Cara menjalankan (XAMPP)
1. Ekstrak folder `tk-pembina` ke `C:\xampp\htdocs\` (di Laragon: folder `www`).
2. Nyalakan Apache dan MySQL, buka `http://localhost/phpmyadmin`, pilih **Import**, lalu pilih `database/database.sql`.
3. Bila MySQL Anda memakai password atau nama lain, ubah `includes/config.php`.
4. Buka `http://localhost/tk-pembina/` (pengunjung) dan `http://localhost/tk-pembina/operator/` (operator, otomatis menuju halaman login).

**Halaman Operator tidak muncul di website.** Tidak ada tombol atau tautan ke Operator di navigasi maupun footer; operator hanya bisa dibuka dengan mengetik alamat folder `/operator/` di browser. Folder ini juga diberi `.htaccess` agar daftar filenya tidak tampil dan tidak diindeks mesin pencari.

Akun operator awal: Mutia Aprila Dova, Chika Tri Ananta, Nia Erliza, M.Shohibul Mighfar.
**Password semuanya `operator123`. Ganti sebelum website dipakai sungguhan** (lihat "Ganti password").

## Struktur folder
```
tk-pembina/
├── index.php                 Beranda
├── profil.php sambutan.php visi-misi.php tenaga.php about.php
├── program.php minat-bakat.php
├── artikel.php artikel-detail.php
├── galeri.php kegiatan-detail.php
├── event.php event-detail.php
├── kontak.php langganan.php  Contact Us dan email langganan di footer
├── includes/                 Bagian yang dipakai bersama (tidak bisa dibuka dari browser)
│   ├── config.php            Pengaturan database dan unggahan
│   ├── db.php                Koneksi PDO + fungsi query aman (prepared statement)
│   ├── functions.php         Fungsi bantu: e(), url(), asset(), pengaturan, CSRF, unggah foto, tanggal
│   ├── ui.php                Potongan tampilan (kartu, hero, bagian)
│   ├── header.php            Kepala halaman + navigasi (set $title, $nav, $theme sebelum di-include)
│   └── footer.php            Footer + pemanggilan app.js
├── operator/                 Halaman Operator (wajib login)
│   ├── login.php logout.php index.php dashboard.php akun.php (ganti password)
│   ├── profil.php sambutan.php program.php minat.php artikel.php galeri.php event.php contact.php footer.php
│   └── includes/             auth.php (login), layout.php (sidebar), crud.php (tambah/ubah/hapus generik)
├── assets/
│   ├── css/style.css         Gaya pengunjung (tema tiap halaman lewat data-theme)
│   ├── css/anim.css          Animasi pengunjung (hero dan dekorasi pinggir tiap tema)
│   ├── css/operator.css      Gaya operator
│   ├── js/app.js             JavaScript pengunjung (tombol menu ponsel, jendela foto galeri)
│   ├── js/operator.js        JavaScript operator (konfirmasi hapus, pratinjau foto)
│   ├── img/                  Gambar statis
│   └── uploads/              Foto yang diunggah operator (eksekusi PHP dimatikan lewat .htaccess)
└── database/database.sql     Struktur tabel + akun operator
```

## Menu Profil (pilihan di navigasi)
Menu **Profil** di navigasi punya pilihan: Semua bagian Profil, Sambutan Kepala Sekolah, Visi dan Misi, Tenaga Pengajar, dan About Us.
Daftarnya diambil dari satu tempat, yaitu `PROFIL_MENU` di `includes/ui.php`. Menambah atau mengubah bagian Profil cukup di sana, dan pilihan di navigasi serta kartu di halaman Profil ikut berubah.
Di sisi operator, menu Profil juga punya pilihan di sidebar: Visi dan Misi, Tenaga Pengajar, About dan Beranda, Sejarah di Beranda.

## Cara kerja singkat
- **Satu header, satu footer.** Navigasi ada di `includes/header.php`, footer di `includes/footer.php`. Ubah sekali, berlaku di semua halaman.
- **Isi footer, sambutan, profil, dan kontak** diatur dari menu Operator (tabel `pengaturan`). Selama masih kosong, website menampilkan tulisan `[placeholder]` sesuai desain.
- **Lokasi peta di halaman Kontak** memakai Leaflet dan OpenStreetMap. Atur latitude dan longitude melalui menu Operator → Contact Us.
- **Foto** diunggah lewat menu Operator. Saat mengubah data, centang "Hapus foto ini" untuk menghapus foto tanpa menghapus datanya, atau pilih file baru untuk menggantinya. Bila belum ada foto, kotak foto tetap tampil sebagai placeholder.
- **Ganti password:** klik nama Anda di pojok kanan atas halaman operator (halaman Akun Saya).
- **Sesi operator** berakhir setelah 15 menit tanpa aktivitas; masuk kembali untuk melanjutkan.
- **Tema tiap halaman** (warna dan huruf judul) diatur dengan `$theme` di bagian atas file halaman, misalnya `$theme = 'hutan';`. Daftar tema ada di `assets/css/style.css` (`[data-theme=...]`).
- **Menambah menu operator baru:** salin `operator/galeri.php`, ubah konfigurasi `$cfg` (nama tabel dan kolom), lalu daftarkan di `OP_MENU` pada `operator/includes/layout.php`.

## Keamanan yang sudah ada
Query memakai prepared statement, password disimpan dengan `password_hash`, form memakai token CSRF, sesi diperbarui saat login, percobaan login dibatasi, unggahan diperiksa jenis dan ukurannya lalu diberi nama acak, dan semua keluaran memakai `htmlspecialchars`.
Sebelum online: ganti password (menu Akun Saya), aktifkan HTTPS, dan buat akun database khusus (jangan memakai `root`) di `includes/config.php`.

## Catatan pengujian
Seluruh alur diuji di browser dengan PHP 8.3 dan MariaDB 10.11 (kompatibel dengan MySQL): impor `database.sql`, login, tambah/ubah/hapus data di semua menu, unggah dan hapus foto, ganti password, formulir kontak, pilihan menu Profil (hover dan keyboard), serta pembacaan data di halaman pengunjung.
