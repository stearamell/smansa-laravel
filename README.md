# 🗄️ Data Siswa SMAN 1 — Laravel Backend

Panel admin data siswa berbasis Laravel 11 + MySQL — deploy ke **Railway**.

## 🚀 Deploy ke Railway (Gratis)

### Langkah 1 — Upload ke GitHub
1. Buka [github.com](https://github.com) → Login
2. Klik **"New repository"**
3. Nama repo: `smansa-laravel`
4. Centang **"Public"** (atau Private jika punya akun berbayar)
5. Klik **"Create repository"**

Upload semua file (atau via Git):
```bash
git init
git add .
git commit -m "first commit"
git branch -M main
git remote add origin https://github.com/USERNAME/smansa-laravel.git
git push -u origin main
```

### Langkah 2 — Buat project di Railway
1. Buka [railway.app](https://railway.app) → Login dengan GitHub
2. Klik **"New Project"** → **"Deploy from GitHub repo"**
3. Pilih repo `smansa-laravel`
4. Railway akan otomatis mendeteksi PHP/Laravel

### Langkah 3 — Tambah database MySQL
1. Di dashboard Railway → klik **"+ New"** → **"Database"** → **"MySQL"**
2. MySQL service akan otomatis terhubung ke project

### Langkah 4 — Set Environment Variables
Di Railway → tab **Variables**, tambahkan satu per satu:

| Variable | Value |
|---|---|
| `APP_KEY` | *(kosongkan dulu, Railway generate otomatis via deploy.sh)* |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-app.railway.app` *(isi setelah dapat URL)* |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `${{MySQL.MYSQL_HOST}}` |
| `DB_PORT` | `${{MySQL.MYSQL_PORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQL_DATABASE}}` |
| `DB_USERNAME` | `${{MySQL.MYSQL_USER}}` |
| `DB_PASSWORD` | `${{MySQL.MYSQL_PASSWORD}}` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `FILESYSTEM_DISK` | `public` |
| `WEBSITE_URL` | `https://USERNAME.github.io/smansa-website` |

> **Tips**: Nilai yang diawali `${{MySQL.` akan otomatis diisi Railway dari database MySQL yang sudah ditambahkan.

### Langkah 5 — Deploy
Railway otomatis deploy setiap kali ada push ke branch `main`.
Proses build bisa dilihat di tab **Deployments**.

Setelah berhasil, URL aplikasi tersedia di tab **Settings** → **Domains**.

### Langkah 6 — Update URL di website
Edit `index.html` di repo `smansa-website`:
```html
<meta name="laravel-url" content="https://your-app.railway.app">
```

---

## 💻 Setup Lokal (XAMPP/Laragon)

```bash
# 1. Clone repo
git clone https://github.com/USERNAME/smansa-laravel.git
cd smansa-laravel

# 2. Install dependencies
composer install

# 3. Setup environment
copy .env.example .env    # Windows
# cp .env.example .env   # Mac/Linux

# 4. Edit .env — isi DB_DATABASE, DB_USERNAME, DB_PASSWORD
# Buat database 'smansa_db' di phpMyAdmin terlebih dahulu

# 5. Generate key
php artisan key:generate

# 6. Buat tabel & isi data contoh
php artisan migrate
php artisan db:seed

# 7. Buat symlink storage (untuk foto)
php artisan storage:link

# 8. Jalankan server
php artisan serve
# Buka: http://localhost:8000
# Login: admin / smansa2025
```

---

## 🔑 Login Default
| Username | Password |
|---|---|
| `admin` | `smansa2025` |

> **⚠️ Segera ganti password setelah login pertama!**

## 📋 API Publik (untuk website)
| Endpoint | Keterangan |
|---|---|
| `GET /api/public/siswa` | Daftar siswa aktif (support `?q=`, `?kelas=`, `?jurusan=`) |
| `GET /api/public/stats` | Statistik ringkasan |
| `GET /api/public/kelas` | Daftar kelas tersedia |
