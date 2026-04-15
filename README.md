# PAPWENS - Artisan Bakery & Specialty Coffee

Web app PAPWENS berbasis **React (Frontend)** + **PHP + MySQL (Backend)** untuk deploy ke **Shared Hosting** tanpa Node.js.

## 📁 Struktur File

```
public_html/
├── index.html          ← React app (entry point)
├── assets/             ← CSS, JS, Gambar (hasil build)
├── api/                ← Backend PHP
│   ├── config.php      ← ⚠️ EDIT INI DULU (DB credentials)
│   ├── index.php       ← Router utama
│   ├── menu.php
│   ├── gallery.php
│   ├── testimonials.php
│   ├── orders.php
│   ├── newsletter.php
│   ├── settings.php
│   └── upload.php
├── uploads/            ← Folder upload gambar (auto-create)
├── .htaccess           ← Apache routing config
└── database.sql        ← Import ke phpMyAdmin
```

## 🚀 Cara Deploy ke Rumahweb / Shared Hosting

### Step 1 — Buat Database di cPanel
1. Login cPanel hosting Anda
2. Buka **MySQL Databases**
3. Buat database baru dan user baru
4. Catat: nama database, username, password

### Step 2 — Import Database
1. Buka **phpMyAdmin** di cPanel
2. Pilih database yang baru dibuat
3. Klik tab **Import**
4. Upload file `database.sql`
5. Klik **Go**

### Step 3 — Edit Konfigurasi
Edit file `api/config.php`, sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'nama_user_db');      // ← ganti
define('DB_PASS', 'password_db');       // ← ganti
define('DB_NAME', 'nama_database');     // ← ganti
define('ADMIN_PASSWORD', '12345');      // ← ganti
```

### Step 4 — Upload ke Hosting
1. Upload **semua file** (kecuali `database.sql` dan `README.md`) ke folder `public_html/`
2. Pastikan `.htaccess` ikut terupload
3. Pastikan folder `uploads/` ada dan writeable (chmod 755)

### Step 5 — Test
- Buka domain Anda → website tampil
- Buka `/admin` → masukkan password admin

## 🔧 Teknologi
- **Frontend**: React + TypeScript (Vite build)
- **Backend**: PHP 8+ + MySQLi
- **Database**: MySQL
- **Server**: Apache (shared hosting)

## ⚠️ Catatan
- PHP minimal versi 8.0
- MySQL minimal versi 5.7
- Apache dengan mod_rewrite aktif
- `AllowOverride All` harus aktif (umumnya sudah di Rumahweb)
