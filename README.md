# TickTrack - Ticket Management System

Aplikasi web untuk manajemen tiket (ticket tracking) yang dibangun dengan **Laravel** (backend) dan **Vue 3 + Vite** (frontend).

## 📋 Daftar Isi

- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Struktur Proyek](#struktur-proyek)

---

## 🔧 Persyaratan Sistem

Sebelum memulai, pastikan Anda telah menginstal:

- **PHP** >= 8.2
- **Composer** (untuk manajemen dependency PHP)
- **Node.js** >= 18 & **npm** atau **yarn** (untuk frontend)
- **MySQL/MariaDB** atau database server lainnya
- **Git** (opsional, untuk version control)

> **💡 Catatan**: Jika menggunakan **Laragon**, semua dependency sudah tersedia.

---

## 📦 Instalasi

### Step 1: Clone atau Extract Proyek

```bash
cd c:\laragon\www\Laravel\TickTrack
```

### Step 2: Setup Backend (Laravel)

#### 2.1 Masuk ke Folder Backend

```bash
cd backend
```

#### 2.2 Install Dependencies PHP

```bash
composer install
```

#### 2.3 Setup Environment File

```bash
cp .env.example .env
```

Kemudian edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticktrack
DB_USERNAME=root
DB_PASSWORD=
```

#### 2.4 Generate Application Key

```bash
php artisan key:generate
```

#### 2.5 Jalankan Database Migrations

```bash
php artisan migrate
```

#### 2.6 (Opsional) Seeder Database

```bash
php artisan db:seed
```

### Step 3: Setup Frontend (Vue 3 + Vite)

#### 3.1 Kembali ke Root Folder

```bash
cd ../frontend
```

#### 3.2 Install Dependencies Node.js

```bash
npm install
```

atau jika menggunakan yarn:

```bash
yarn install
```

---

## ⚙️ Konfigurasi

### Backend Configuration

Pastikan file `backend/.env` sudah dikonfigurasi dengan benar:

- **APP_NAME**: Nama aplikasi
- **APP_ENV**: Environment (local/production)
- **APP_DEBUG**: Debug mode (true/false)
- **DB\_\***: Database connection settings
- **API_URL**: URL untuk API (sesuaikan dengan kebutuhan)

### Frontend Configuration

File `frontend/vite.config.js` sudah dikonfigurasi untuk development dan production. Pastikan backend API URL sesuai dengan setting di frontend jika diperlukan.

---

## 🚀 Menjalankan Aplikasi

### Opsi 1: Menggunakan Laragon GUI

1. Buka **Laragon**
2. Pilih proyek **TickTrack**
3. Klik tombol **Start**
4. Aplikasi akan berjalan di `http://localhost/TickTrack`

### Opsi 2: Menjalankan Manual di Terminal

#### Terminal 1 - Backend (Laravel Development Server)

```bash
cd backend
php artisan serve
```

Server akan berjalan di `http://127.0.0.1:8000` (atau port yang tersedia)

#### Terminal 2 - Frontend (Vite Development Server)

```bash
cd frontend
npm run dev
```

Server akan berjalan di `http://localhost:5173` (atau port yang tersedia)

> **Catatan**: Pastikan kedua server berjalan bersamaan untuk development.

---

## 📂 Struktur Proyek

```
TickTrack/
├── backend/                    # Laravel Backend
│   ├── app/
│   │   ├── Http/              # Controllers, Requests, Resources
│   │   ├── Models/            # Eloquent Models (Ticket, TicketReply, User)
│   │   └── Providers/         # Service Providers
│   ├── config/                # Konfigurasi aplikasi
│   ├── database/
│   │   ├── migrations/        # Database migrations
│   │   ├── seeders/           # Database seeders
│   │   └── factories/         # Model factories
│   ├── routes/                # API routes
│   ├── tests/                 # Unit & Feature tests
│   ├── .env                   # Environment variables
│   ├── composer.json          # PHP dependencies
│   └── artisan                # Laravel CLI
│
├── frontend/                  # Vue 3 + Vite Frontend
│   ├── src/
│   │   ├── components/        # Vue components
│   │   ├── views/             # Page views
│   │   ├── router/            # Vue Router setup
│   │   ├── stores/            # State management
│   │   ├── helpers/           # Helper functions
│   │   ├── App.vue            # Root component
│   │   └── main.js            # Entry point
│   ├── public/                # Static assets
│   ├── package.json           # NPM dependencies
│   ├── vite.config.js         # Vite configuration
│   └── index.html             # HTML entry point
│
└── README.md                  # Dokumentasi ini
```

---

## 🔌 API Endpoints

Backend menyediakan API endpoints untuk operasi ticket management. Endpoint akan accessible di:

```
http://127.0.0.1:8000/api/
```

Contoh endpoints:

- `GET /api/tickets` - Daftar semua ticket
- `POST /api/tickets` - Buat ticket baru
- `GET /api/tickets/{id}` - Detail ticket
- `PUT /api/tickets/{id}` - Update ticket
- `DELETE /api/tickets/{id}` - Hapus ticket

---

## 📝 Commands Penting

### Backend Commands

```bash
# Jalankan migrations
php artisan migrate

# Rollback migrations terakhir
php artisan migrate:rollback

# Reset semua migrations
php artisan migrate:reset

# Seeder database
php artisan db:seed

# Jalankan tests
php artisan test

# Generate dokumentasi
php artisan tinker
```

### Frontend Commands

```bash
# Development server
npm run dev

# Build untuk production
npm run build

# Preview production build
npm run preview

# Lint & format
npm run lint
```

---

## 🧪 Testing

### Jalankan Tests (Backend)

```bash
cd backend
php artisan test
```

---

## 🌐 Hosting & Deployment

### Build Frontend untuk Production

```bash
cd frontend
npm run build
```

Output akan tersimpan di folder `frontend/dist/`

### Persiapan Backend untuk Production

1. Set `APP_ENV=production` di `.env`
2. Set `APP_DEBUG=false` di `.env`
3. Optimize autoloader:

```bash
php artisan optimize
```

---

## 📞 Support & Troubleshooting

### Port Sudah Terpakai

Jika port 8000 atau 5173 sudah terpakai, Anda dapat mengubahnya:

**Backend**:

```bash
php artisan serve --port=8001
```

**Frontend**:

```bash
npm run dev -- --port 5174
```

### Database Connection Error

Pastikan:

- MySQL/MariaDB service berjalan
- Database credentials di `.env` benar
- Database sudah dibuat

### Frontend tidak bisa connect ke Backend

Pastikan backend URL di frontend config sesuai dengan yang sedang running.

---

## 📄 Lisensi

Project ini bersifat private/internal.

---

## 👨‍💻 Author

TickTrack Development Team
