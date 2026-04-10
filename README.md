# Aplikasi Daftar Pegawai — Traspac

Aplikasi manajemen data pegawai berbasis web dengan fitur autentikasi JWT, pengelolaan master data, dan ekspor PDF.

**Stack:** Laravel 13 (Backend) · Nuxt 4 (Frontend) · MySQL  
**Auth:** JWT (`php-open-source-saver/jwt-auth`)

---

## Fitur

- Login & autentikasi berbasis JWT
- CRUD Pegawai (dengan foto, NIP, jabatan, golongan, unit kerja)
- Master data: Golongan, Jabatan, Unit Kerja
- Ekspor daftar pegawai ke PDF
- Ubah profil & ganti password

## Komponen UI

| Komponen | Lokasi |
|---|---|
| Tree / Sidebar | `frontend/components/layout/Sidebar.vue` |
| Data table | `frontend/pages/dashboard/pegawai/index.vue` |
| Combo box | `frontend/components/ui/ComboBox.vue` |
| File upload | `frontend/components/ui/FileUpload.vue` |
| Radio button | `frontend/components/ui/RadioGroup.vue` |
| Pagination | `frontend/components/ui/Pagination.vue` |

---

## Prasyarat

- PHP >= 8.2 + Composer
- Node.js >= 18 + npm
- MySQL

---

## Cara Menjalankan

### 1. Siapkan Database

Buat database MySQL:

```sql
CREATE DATABASE traspac_pegawai;
```

### 2. Backend (Laravel)

```bash
cd backend

# Install dependensi
composer install

# Salin dan konfigurasi .env
cp .env.example .env
```

Edit `backend/.env`:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=traspac_pegawai
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Generate app key & JWT secret
php artisan key:generate
php artisan jwt:secret

# Jalankan migrasi dan seeder
php artisan migrate:fresh --seed

# Jalankan server
php artisan serve
# → http://localhost:8000
```

### 3. Frontend (Nuxt 4)

```bash
cd frontend

# Install dependensi
npm install

# Jalankan dev server
npm run dev
# → http://localhost:3000
```

---

## Login Default

| Email | Password |
|---|---|
| admin@gmail.com | admin1234 |

---

## Struktur Proyek

```
tes-traspac/
├── backend/      # Laravel 13 — REST API
└── frontend/     # Nuxt 4 — UI
```

## API Endpoints Utama

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/v1/login` | Login |
| POST | `/api/v1/logout` | Logout |
| POST | `/api/v1/validateToken` | Validasi token |
| PUT | `/api/v1/changePassword` | Ganti password |
| GET/POST | `/api/v1/pegawai` | Daftar & tambah pegawai |
| GET/PUT/DELETE | `/api/v1/pegawai/{id}` | Detail, ubah, hapus pegawai |
| PUT | `/api/v1/ubahProfile/{id}` | Upload foto profil |
| GET | `/api/v1/generate-pdf` | Ekspor PDF |
| GET/POST | `/api/v1/golongan` | Master golongan |
| GET/POST | `/api/v1/jabatan` | Master jabatan |
| GET/POST | `/api/v1/unitKerja` | Master unit kerja |
