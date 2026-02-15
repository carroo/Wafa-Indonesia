# Recruitment Lead Management System

Aplikasi untuk mengelola data pendaftar program rekrutmen. Ada 2 bagian:
1. **Landing Page** - Untuk pendaftar mengisi form
2. **Admin Panel** - Untuk admin mengelola data pendaftar

## 🛠 Teknologi

- **Backend:** Laravel 12 (PHP Framework)
- **Frontend:** Next.js 15 (React Framework)

**Demo Login Admin:**
- Email: `admin@example.com`
- Password: `password`

## 🎯 Fitur Aplikasi

### Untuk Pendaftar (Publik)
- Buka landing page
- Isi form: nama, email, no HP, institusi
- Klik submit
- Selesai! Data tersimpan

### Untuk Admin
- Login dengan email & password
- Lihat dashboard (statistik & aktivitas)
- Kelola data pendaftar:
  - Lihat semua data
  - Cari data
  - Tambah data baru
  - Edit data
  - Hapus data
- Lihat log aktivitas (siapa melakukan apa)
- Logout

## 📡 Endpoint API

**Tanpa Login:**
- `POST /api/auth/login` - Login admin
- `POST /api/leads/register` - Daftar dari landing page

**Harus Login (Pakai Token):**
- `GET /api/leads` - Lihat semua data pendaftar
- `POST /api/leads` - Tambah data baru
- `PUT /api/leads/{id}` - Edit data
- `DELETE /api/leads/{id}` - Hapus data
- `GET /api/activity-logs` - Lihat log aktivitas

## 🔒 Keamanan

Aplikasi ini dilindungi dengan:

1. **JWT Token** - Login pakai token yang akan expired dalam 60 menit
2. **Password di-Hash** - Password tidak disimpan dalam bentuk teks biasa (Bcrypt)
3. **Validasi Form** - Semua input divalidasi sebelum disimpan (server & client)
4. **SQL Injection Protection** - Menggunakan Laravel ORM (Eloquent)
5. **XSS Protection** - Output otomatis di-escape oleh React
6. **CORS Protection** - Hanya localhost:4000 yang bisa akses API (file: `config/cors.php`)
7. **Mass Assignment Protection** - Model menggunakan `$fillable` untuk whitelist field
8. **Activity Log** - Semua aktivitas tercatat (user, IP address, waktu, perubahan data)

---
