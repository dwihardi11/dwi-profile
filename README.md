# Website Portofolio Dwi Hardiansyah

Website portofolio pribadi yang modern, responsif, dibangun menggunakan PHP Native (arsitektur MVC), MySQL, dan Bootstrap 5. Memiliki desain glossy yang elegan dengan animasi halus dan antarmuka yang mudah digunakan.

![Portfolio Website](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)
![License](https://img.shields.io/badge/Lisensi-MIT-green)

## 📸 Screenshot

### Homepage
![Homepage](assets/img/screenshots/home.png)

### Admin Panel
![Admin Panel](assets/img/screenshots/admin.png)

## 🌟 Fitur Utama

### Tampilan Depan (Frontend)
- **Desain Modern & Glossy**: Tampilan UI yang elegan dengan efek gradien dan glassmorphism
- **Sepenuhnya Responsif**: Desain mobile-friendly yang bekerja dengan sempurna di semua perangkat
- **Animasi Halus**: Animasi CSS dan interaksi JavaScript yang menarik
- **Tipografi Profesional**: Font berkualitas tinggi (Poppins & Inter) untuk keterbacaan yang lebih baik
- **Elemen Interaktif**: Efek hover, transisi, dan micro-interactions yang menarik

### Sistem Backend
- **PHP Native MVC**: Arsitektur yang bersih dan modular dengan pola Model-View-Controller
- **Database MySQL**: Penyimpanan data yang aman dengan prepared statements
- **Panel Admin**: Operasi CRUD lengkap untuk proyek dan keahlian
- **Formulir Kontak**: Formulir kontak yang aman dengan validasi
- **Manajemen Sesi**: Sistem autentikasi yang aman

### Halaman Website
1. **Beranda**: Hero section dengan efek typewriter animasi, statistik, proyek unggulan
2. **Tentang Saya**: Informasi pribadi dan layanan yang ditawarkan
3. **Visi & Misi**: Tujuan profesional dan nilai-nilai inti
4. **Keahlian**: Keahlian yang dikategorikan dengan progress bar dan soft skills
5. **Proyek**: Showcase portofolio dengan filter proyek
6. **Kontak**: Formulir kontak fungsional dengan validasi

## 📁 Struktur Proyek

Struktur folder proyek ini diorganisir dengan rapi dan mudah dipahami:

```
/dwi-profile/
│
├── /assets/                    # Aset statis website
│   ├── /css/
│   │   └── style.css          # CSS kustom dengan efek glossy
│   ├── /js/
│   │   └── main.js            # JavaScript untuk interaksi
│   ├── /img/
│   │   ├── /profile/          # Foto profil
│   │   └── /projects/         # Foto proyek (otomatis dibuat)
│   └── /vendor/               # Library eksternal (Bootstrap)
│
├── /config/
│   └── database.php           # Konfigurasi koneksi database
│
├── /controllers/              # Controller - Menangani logika
│   ├── HomeController.php     # Controller halaman utama
│   ├── ProjectController.php  # Manajemen proyek
│   └── ContactController.php  # Penanganan formulir kontak
│
├── /models/                   # Model - Berinteraksi dengan database
│   ├── Project.php            # Model Proyek (CRUD)
│   └── Skill.php              # Model Keahlian (CRUD)
│
├── /views/                    # Views - Tampilan website
│   ├── /layouts/
│   │   ├── header.php         # Header halaman dengan meta tags
│   │   ├── navbar.php         # Menu navigasi
│   │   └── footer.php         # Footer dengan link
│   │
│   └── /pages/
│       ├── home.php           # Halaman beranda
│       ├── about.php          # Halaman tentang
│       ├── vision-mission.php # Visi & Misi
│       ├── skills.php         # Tampilan keahlian
│       ├── projects.php       # Showcase portofolio
│       └── contact.php        # Formulir kontak
│
├── /admin/                    # Panel Admin
│   ├── login.php              # Halaman login admin
│   ├── dashboard.php          # Dashboard admin
│   ├── project-manage.php     # Manajemen proyek
│   ├── skill-manage.php       # Manajemen keahlian
│   ├── contact-messages.php   # Pesan masuk
│   └── logout.php             # Logout
│
├── /database/
│   └── dwi_profile.sql        # Skema database
│
├── index.php                  # Titik masuk & routing
├── .htaccess                  # Konfigurasi Apache
├── README.md                  # Dokumentasi proyek (file ini)
└── TROUBLESHOOTING.md         # Panduan troubleshooting
```

## 🎯 Apa itu MVC?

MVC (Model-View-Controller) adalah pola arsitektur yang memisahkan kode menjadi 3 bagian:

- **Model**: Mengelola data dan logika bisnis (berinteraksi dengan database)
- **View**: Menampilkan tampilan kepada user (HTML, CSS)
- **Controller**: Menghubungkan Model dan View (menangani request)

**Kenapa MVC?**
✅ Kode lebih terorganisir
✅ Mudah dikembangkan
✅ Mudah dicari errornya
✅ Bisa dikerjakan oleh tim

## 🚀 Panduan Instalasi

### Persyaratan Sistem (Prerequisites)

Sebelum memulai, pastikan komputer Anda sudah terinstall:

- **PHP 7.4** atau lebih tinggi
- **MySQL 5.7+** atau MariaDB 10.2+
- **Apache** dengan mod_rewrite enabled
- **XAMPP/WAMP/MAMP** (sudah termasuk PHP, MySQL, Apache)

### Cara Instalasi (Langkah demi Langkah)

#### Langkah 1: Download Proyek

**Opsi A: Menggunakan Git**
```bash
git clone https://github.com/yourusername/dwi-profile.git
cd dwi-profile
```

**Opsi B: Download ZIP**
1. Klik tombol "Code" di GitHub
2. Pilih "Download ZIP"
3. Extract file tersebut
4. Pindahkan ke folder `htdocs` (jika menggunakan XAMPP di `C:\xampp\htdocs\`)

#### Langkah 2: Buat Database

**Buka phpMyAdmin:**
1. Buka browser dan ketik `http://localhost/phpmyadmin`
2. Klik tab "New" (Baharu)
3. Masukkan nama database: `dwi_profile`
4. Klik "Create"

**Atau menggunakan MySQL Command Line:**
```sql
CREATE DATABASE dwi_profile CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### Langkah 3: Import Database

**Menggunakan phpMyAdmin:**
1. Pilih database `dwi_profile`
2. Klik tab "Import"
3. Pilih file `database/dwi_profile.sql`
4. Klik "Go" (Kirim)

**Atau menggunakan Command Line:**
```bash
mysql -u root -p dwi_profile < database/dwi_profile.sql
```

#### Langkah 4: Konfigurasi Koneksi Database

Buka file `config/database.php` dan sesuaikan dengan konfigurasi Anda:

```php
<?php
class Database {
    private $host = "localhost";      // Server database (biasanya localhost)
    private $db_name = "dwi_profile"; // Nama database yang baru dibuat
    private $username = "root";       // Username MySQL (default: root)
    private $password = "";           // Password MySQL (default XAMPP: kosong)

    // ... sisanya jangan diubah
}
```

**Default XAMPP:**
- Username: `root`
- Password: `(kosongkan)`

**Default WAMP:**
- Username: `root`
- Password: `(kosongkan)`

#### Langkah 5: Atur Folder Permissions

Pastikan folder berikut bisa ditulisi (writable):

```bash
# Untuk Linux/Mac
chmod 755 assets/img/projects
chmod 644 config/database.php
```

**Untuk Windows:**
- Biasanya otomatis writable
- Jika ada error, klik kanan folder → Properties → Security → Full Control

#### Langkah 6: Testing Website

Buka browser dan akses:

- **Website Utama**: `http://localhost/dwi-profile/`
- **Panel Admin**: `http://localhost/dwi-profile/admin/login.php`

### Login Admin Default

- **Username**: `admin`
- **Password**: `password`

⚠️ **PENTING**: Segera ganti password setelah login pertama!

## 🔧 Kustomisasi

### Mengubah Informasi Pribadi

Edit file-file berikut untuk mengubah konten:

1. **Informasi Pribadi**: Edit `views/pages/about.php`
2. **Informasi Kontak**: Edit `views/layouts/footer.php`
3. **Link Sosial Media**: Edit di seluruh file proyek
4. **Foto Profil**: Ganti di folder `assets/img/profile/`

### Cara Mengganti Warna

Buka file `assets/css/style.css` dan cari bagian CSS Variables:

```css
:root {
    /* Warna Utama */
    --primary-color: #667eea;      /* Ungu */
    --secondary-color: #764ba2;    /* Ungu gelap */
    --accent-color: #f093fb;       /* Pink */

    /* Teks */
    --text-primary: #2d3748;       /* Warna teks utama */
    --text-secondary: #718096;     /* Warna teks sekunder */

    /* Background */
    --bg-primary: #ffffff;         /* Background putih */
    --bg-secondary: #f7fafc;       /* Background abu-abu */

    /* ... lainnya */
}
```

**Contoh Mengganti ke Biru:**
```css
:root {
    --primary-color: #4299e1;      /* Biru */
    --secondary-color: #3182ce;    /* Biru gelap */
    --accent-color: #63b3ed;       /* Biru muda */
}
```

### Cara Mengganti Font

Website menggunakan Google Fonts (Poppins & Inter). Untuk mengganti:

1. Buka `views/layouts/header.php`
2. Cari link Google Fonts
3. Ganti dengan font yang diinginkan

```html
<!-- Contoh: Mengganti ke Roboto -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
```

4. Lalu di `assets/css/style.css`:
```css
body {
    font-family: 'Roboto', sans-serif;  /* Ganti Poppins dengan Roboto */
}
```

## 🔒 Fitur Keamanan

Website ini dilengkapi berbagai fitur keamanan:

✅ **Prepared Statements**: Semua query SQL menggunakan parameterized queries (mencegah SQL Injection)
✅ **Validasi Input**: Semua input user divalidasi dan dibersihkan
✅ **Proteksi CSRF**: Autentikasi berbasis session
✅ **Proteksi XSS**: Output escaping dengan `htmlspecialchars()`
✅ **Password Hashing**: Menggunakan `password_hash()` dan `password_verify()`
✅ **Proteksi Folder**: `.htaccess` mencegah directory browsing

## 📱 Browser yang Didukung

Website ini bekerja dengan baik di:

- ✅ Chrome (terbaru)
- ✅ Firefox (terbaru)
- ✅ Safari (terbaru)
- ✅ Edge (terbaru)
- ✅ Opera (terbaru)
- ✅ Browser Mobile (Safari iOS, Chrome Mobile)

## 🛠️ Teknologi yang Digunakan

### Backend
- **PHP 7.4+** (Native/Pure, tanpa framework)
- **MySQL 5.7+** / MariaDB

### Frontend
- **HTML5** - Struktur halaman
- **CSS3** - Styling dan animasi
- **JavaScript ES6+** - Interaktivitas

### Framework & Library
- **Bootstrap 5.3.2** - Framework CSS responsif
- **Bootstrap Icons 1.11.1** - Icon set
- **Google Fonts** - Tipografi (Poppins, Inter)

## 📝 Fitur Panel Admin

### Dashboard
- 📊 Statistik overview (jumlah proyek, keahlian, dll)
- 📋 Daftar proyek terbaru
- ⚡ Quick actions
- 💻 Informasi sistem

### Manajemen Proyek
- ➕ **Create**: Tambah proyek baru
- 👁️ **Read**: Lihat daftar proyek
- ✏️ **Update**: Edit proyek yang ada
- 🗑️ **Delete**: Hapus proyek
- 📷 Upload gambar proyek
- 🏷️ Manajemen kategori
- 🎯 Kontrol status (aktif/nonaktif)
- 💡 Tags teknologi

### Manajemen Keahlian
- CRUD lengkap untuk keahlian
- Kategorisasi (Frontend, Backend, Database, dll)
- Progress bar visualisasi
- Icon support

### Autentikasi
- 🔐 Sistem login yang aman
- 👤 Manajemen session
- 🚪 Logout functionality

## 🎓 Belajar dari Proyek Ini

Proyek ini cocok untuk belajar:

### Konsep PHP
- ✅ PHP Native (tanpa framework)
- ✅ MVC Architecture
- ✅ PDO (PHP Data Objects)
- ✅ Session Management
- ✅ Form Handling
- ✅ File Upload

### Konsep MySQL
- ✅ CRUD Operations
- ✅ Prepared Statements
- ✅ Database Relationships
- ✅ Database Design

### Konsep Web Development
- ✅ Responsive Design
- ✅ CSS Animations
- ✅ JavaScript Interactions
- ✅ RESTful Routing
- ✅ Security Best Practices

## 🐛 Troubleshooting (Masalah yang Sering Terjadi)

### Masalah 1: Error Koneksi Database

**Error**: "Connection error" atau "Could not connect to database"

**Solusi**:
1. Pastikan MySQL server berjalan (buka XAMPP Control Panel → Start MySQL)
2. Cek kredensial di `config/database.php`
3. Pastikan database `dwi_profile` sudah dibuat
4. Cek apakah password MySQL benar

### Masalah 2: Error 403 Forbidden di Admin

**Error**: "You don't have permission to access this resource"

**Solusi**:
1. Pastikan file `admin/.htaccess` ada
2. Akses langsung ke: `http://localhost/dwi-profile/admin/login.php`
3. Restart Apache
4. Baca file `TROUBLESHOOTING.md` untuk detail lengkap

### Masalah 3: Gambar Tidak Bisa Diupload

**Error**: Gambar tidak terupload saat tambah proyek

**Solusi**:
1. Pastikan folder `assets/img/projects` ada
2. Cek permission folder (755)
3. Cek `php.ini` → `upload_max_filesize = 10M`
4. Pastikan ekstensi file yang diizinkan (jpg, png, gif)

### Masalah 4: Styling Tidak Muncul

**Error**: Tampilan berantakan atau CSS tidak ter-load

**Solusi**:
1. Clear browser cache (Ctrl + F5)
2. Cek file `assets/css/style.css` ada
3. Cek path CSS di `views/layouts/header.php`
4. Buka inspect element → tab Network → cari file CSS

### Masalah 5: Blank White Screen

**Error**: Halaman putih kosong tanpa error

**Solusi**:
1. Enable error display di `index.php` ( uncomment baris error_reporting)
2. Cek error log Apache
3. Pastikan tidak ada syntax error di PHP
4. Cek versi PHP (harus 7.4+)

## 📄 Lisensi

Proyek ini adalah open source dan tersedia di bawah [MIT License](LICENSE).

Artinya:
- ✅ Bisa digunakan secara gratis
- ✅ Bisa dimodifikasi
- ✅ Bisa digunakan untuk proyek komersial
- ✅ Wajib menyertakan credit ke pembuat asli

## 👤 Penulis

**Dwi Hardiansyah**
- 🌐 Website: [https://dwi-hardiansyah.com](https://dwi-hardiansyah.com)
- 📧 Email: contact@dwi-hardiansyah.com
- 🐙 GitHub: [@dwihardiansyah](https://github.com/dwihardiansyah)
- 💼 LinkedIn: [@dwihardiansyah](https://linkedin.com/in/dwihardiansyah)

## 🤝 Berkontribusi

Kontribusi, laporan issue, dan request fitur sangat welcome!

**Cara Berkontribusi:**

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/FiturKeren`)
3. Commit perubahan Anda (`git commit -m 'Menambahkan fitur keren'`)
4. Push ke branch (`git push origin feature/FiturKeren`)
5. Buat Pull Request di GitHub

## 🙏 Ucapan Terima Kasih

Terima kasih kepada:
- Tim **Bootstrap** untuk framework yang amazing
- **Bootstrap Icons** untuk set icon yang lengkap
- **Google Fonts** untuk tipografi yang indah
- Komunitas **PHP** yang selalu membantu

## 📞 Dukungan & Bantuan

Jika ada pertanyaan atau butuh bantuan:

- 📌 Buka **Issue** di GitHub
- 📧 Kirim email ke: contact@dwi-hardiansyah.com
- 💬 Hubungi melalui social media

## 📚 Resources Tambahan

### Tutorial Belajar
- [W3Schools PHP](https://www.w3schools.com/php/)
- [W3Schools MySQL](https://www.w3schools.com/mysql/)
- [Bootstrap Documentation](https://getbootstrap.com/docs/5.3/getting-started/introduction/)

### Referensi
- [PHP Manual](https://www.php.net/manual/en/)
- [MySQL Reference](https://dev.mysql.com/doc/)
- [MDN Web Docs](https://developer.mozilla.org/)

## 🎉 Fitur yang Akan Datang (Roadmap)

- [ ] Blog System
- [ ] Comments Section
- [ ] Multi-language Support
- [ ] Dark Mode Toggle
- [ ] Search Functionality
- [ ] Email Notifications
- [ ] REST API
- [ ] Testing Suite

---

Dibuat oleh **Dwi Hardiansyah**

