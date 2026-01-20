# Troubleshooting Guide - Dwi Hardiansyah Portfolio

## Error 403 Forbidden pada Admin Panel

Jika Anda mengalami error **403 Forbidden** saat mengakses `http://localhost/dwi-profile/admin/`, ikuti langkah-langkah berikut:

### Solusi 1: Periksa File .htaccess

Pastikan file `.htaccess` ada di folder `admin/`:

```bash
# File harus ada di:
D:\Sites\dwi-profile\admin\.htaccess
```

### Solusi 2: Permission Folder dan File

Jika menggunakan Windows (XAMPP/WAMP):

1. Klik kanan folder `admin`
2. Pilih **Properties** → **Security**
3. Pastikan user memiliki **Full Control**

Jika menggunakan Linux/Mac:

```bash
chmod -R 755 admin/
chmod 644 admin/*.php
```

### Solusi 3: Apache Configuration

Untuk XAMPP:
1. Buka `httpd.conf` di `C:\xampp\apache\conf\`
2. Cari dan pastikan:
```apache
LoadModule rewrite_module modules/mod_rewrite.so
```
3. Restart Apache

### Solusi 4: Akses Langsung File

Coba akses langsung ke file login:
```
http://localhost/dwi-profile/admin/login.php
```

Bukan ke folder:
```
http://localhost/dwi-profile/admin/
```

### Solusi 5: Disable .htaccess Sementara

Jika masih error, coba rename `.htaccess` di folder utama:

```bash
cd D:\Sites\dwi-profile
mv .htaccess .htaccess.backup
```

Lalu coba akses kembali admin panel.

## Masalah Database Connection

### Error: "Connection error"

1. Pastikan MySQL server berjalan
2. Cek kredensial di `config/database.php`
3. Pastikan database `dwi_profile` sudah dibuat

Import database jika belum:
```bash
mysql -u root -p dwi_profile < database/dwi_profile.sql
```

## Masalah Upload Gambar

### Gambar tidak terupload

1. Cek folder permission:
```bash
chmod 755 assets/img/projects
```

2. Cek PHP configuration di `php.ini`:
```ini
upload_max_filesize = 10M
post_max_size = 10M
file_uploads = On
```

3. Pastikan folder exists:
```bash
mkdir -p assets/img/projects
```

## Masalah Styling tidak muncul

### CSS tidak ter-load

1. Clear browser cache (Ctrl+F5)
2. Cek path CSS di `views/layouts/header.php`
3. Pastikan file `assets/css/style.css` exists

## Masalah Session/Login

### Tidak bisa login

1. Pastikan cookie browser enabled
2. Cek session.save_path di `php.ini`
3. Hapus cookies dan cache browser

### Auto logout

1. Cek session timeout di `php.ini`:
```ini
session.gc_maxlifetime = 1440
```

## Testing Admin Panel

### Default Credentials

- **Username**: `admin`
- **Password**: `password`

⚠️ **GANTI PASSWORD SETELAH LOGIN PERTAMA!**

### Cara mengganti password:

1. Login ke admin panel
2. Buka PHPMyAdmin
3. Table: `admin`
4. Generate password hash baru:
```php
<?php
$newPassword = "your_new_password";
$hash = password_hash($newPassword, PASSWORD_DEFAULT);
echo $hash;
?>
```

5. Update di database:
```sql
UPDATE admin SET password = '$2y$10$...' WHERE username = 'admin';
```

## Masalah Lainnya

### White Screen / Blank Page

1. Enable error display di `index.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

2. Cek error log Apache:
```bash
# XAMPP Windows
C:\xampp\apache\logs\error.log

# Linux
/var/log/apache2/error.log
```

### URLs tidak bekerja

1. Pastikan mod_rewrite aktif
2. Cek file `.htaccess`
3. Gunakan URL lengkap dengan `index.php`:
```
http://localhost/dwi-profile/index.php?page=admin
```

## Support

Jika masalah masih berlanjut:

1. Cek PHP version: `php -v` (required 7.4+)
2. Cek MySQL version: `mysql --version` (required 5.7+)
3. Pastikan Apache versi terbaru

## Quick Fix Commands

```bash
# Windows (XAMPP)
# 1. Restart Apache
# 2. Restart MySQL

# Linux
sudo systemctl restart apache2
sudo systemctl restart mysql

# Mac (MAMP)
# Restart MAMP dari aplikasi
```

---

**Last Updated**: 2025
**Version**: 1.0.0
