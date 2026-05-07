# 🏕️ Website Profil Pramuka SMPN 2 Katapang

Sistem informasi web profil Gugus Depan Pramuka SMPN 2 Katapang — dibangun dengan PHP Native & MySQL.

---

## 📁 Struktur Folder

```
pramuka-smpn2katapang/
├── index.php                   ← Halaman beranda
├── includes/
│   ├── config.php              ← Konfigurasi database & konstanta
│   ├── header.php              ← Header & navbar (include)
│   └── footer.php             ← Footer (include)
├── pages/
│   ├── profil.php              ← Profil gugus depan
│   ├── pembina.php             ← Data pembina
│   ├── pengurus.php            ← Dewan ambalan
│   ├── kegiatan.php            ← Daftar kegiatan
│   ├── kegiatan-detail.php     ← Detail kegiatan
│   ├── prestasi.php            ← Daftar prestasi
│   ├── galeri.php              ← Galeri foto
│   ├── berita.php              ← Daftar berita
│   ├── berita-detail.php       ← Detail berita
│   └── kontak.php              ← Form kontak
├── admin/
│   ├── index.php               ← Dashboard admin
│   ├── login.php               ← Login admin
│   ├── logout.php              ← Logout
│   ├── includes/
│   │   ├── header.php          ← Header admin (sidebar)
│   │   └── footer.php          ← Footer admin
│   └── pages/
│       ├── profil.php          ← Edit profil gugus depan
│       ├── pembina.php         ← CRUD pembina
│       ├── pengurus.php        ← CRUD dewan ambalan
│       ├── kegiatan.php        ← CRUD kegiatan
│       ├── prestasi.php        ← CRUD prestasi
│       ├── galeri.php          ← CRUD galeri
│       ├── berita.php          ← CRUD berita/artikel
│       └── pesan.php           ← Inbox pesan kontak
├── assets/
│   ├── css/style.css           ← Stylesheet utama
│   ├── js/main.js              ← JavaScript utama
│   └── images/
│       ├── kegiatan/           ← Upload foto kegiatan
│       ├── pembina/            ← Upload foto pembina
│       ├── pengurus/           ← Upload foto pengurus
│       ├── galeri/             ← Upload foto galeri
│       └── berita/             ← Upload foto berita
└── data/
    └── database.sql            ← SQL skema & data awal
```

---

## ⚙️ Cara Instalasi

### 1. Persiapan
- Install **XAMPP** / **WAMP** / **Laragon** di komputer kamu
- Pastikan PHP >= 7.4 dan MySQL aktif

### 2. Letakkan Folder
```
Salin folder `pramuka-smpn2katapang` ke:
→ XAMPP: C:/xampp/htdocs/
→ WAMP: C:/wamp64/www/
→ Laragon: C:/laragon/www/
```

### 3. Buat Database
1. Buka **phpMyAdmin** → http://localhost/phpmyadmin
2. Klik **"New"** → Buat database `pramuka_smpn2katapang`
3. Pilih database tersebut → klik tab **Import**
4. Upload file `data/database.sql` → klik **Go**

### 4. Konfigurasi Database
Buka `includes/config.php` dan sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // username MySQL kamu
define('DB_PASS', '');           // password MySQL kamu
define('DB_NAME', 'pramuka_smpn2katapang');
define('SITE_URL', 'http://localhost/pramuka-smpn2katapang');
```

### 5. Buat Folder Upload
Pastikan folder berikut ada dan bisa ditulis (writable):
- `assets/images/kegiatan/`
- `assets/images/pembina/`
- `assets/images/pengurus/`
- `assets/images/galeri/`
- `assets/images/berita/`

### 6. Akses Website
- **Frontend:** http://localhost/pramuka-smpn2katapang/
- **Admin Panel:** http://localhost/pramuka-smpn2katapang/admin/login.php

---

## 🔑 Akun Admin Default

| Username | Password |
|----------|----------|
| `admin`  | `password` |

> ⚠️ **Ganti password segera** setelah login pertama kali!
> Gunakan fungsi `password_hash('password_baru', PASSWORD_DEFAULT)` lalu update di tabel `admin`.

---

## ✨ Fitur Website

### Halaman Publik
| Halaman | Deskripsi |
|---------|-----------|
| Beranda | Hero, statistik, kegiatan, prestasi, pembina |
| Profil | Sejarah, visi, misi gugus depan |
| Pembina | Data seluruh pembina |
| Dewan Ambalan | Struktur pengurus per periode |
| Kegiatan | Daftar kegiatan dengan filter kategori + paginasi |
| Prestasi | Pencapaian dengan filter tingkat |
| Galeri | Foto-foto kegiatan dengan lightbox |
| Berita | Artikel dengan paginasi |
| Kontak | Form pesan yang tersimpan ke database |

### Panel Admin
| Fitur | Deskripsi |
|-------|-----------|
| Dashboard | Statistik ringkas + kegiatan & pesan terbaru |
| Kelola Profil | Edit info gugus depan, visi, misi |
| Kelola Pembina | Tambah, edit, hapus data pembina |
| Kelola Dewan Ambalan | Tambah, edit, hapus per periode |
| Kelola Kegiatan | CRUD + upload foto + status kegiatan |
| Kelola Prestasi | CRUD prestasi dengan tingkat |
| Kelola Galeri | Upload & hapus foto galeri |
| Kelola Berita | CRUD artikel dengan status terbit/draf |
| Pesan Masuk | Inbox pesan dari form kontak |

---

## 🛠️ Teknologi
- **Backend:** PHP 7.4+ Native (tanpa framework)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript Vanilla
- **Font:** Plus Jakarta Sans + Merriweather (Google Fonts)
- **Icons:** Font Awesome 6

---

## 📝 Catatan Pengembangan
- Password di-hash menggunakan `password_hash()` PHP
- Input di-sanitasi menggunakan `mysqli_real_escape_string` + `htmlspecialchars`
- File upload dibatasi hanya tipe gambar
- Session-based authentication untuk admin panel
