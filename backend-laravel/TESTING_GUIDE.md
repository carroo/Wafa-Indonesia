# Testing RESTful API

## Menggunakan curl atau Postman

### Public Endpoint (No Auth Required)

### 1. Register Lead from Landing Page
```bash
curl -X POST http://localhost:8000/api/leads/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Ahmad Fauzi",
    "phone": "081234567890",
    "email": "ahmad@example.com",
    "institution": "Universitas Indonesia"
  }'
```

---

## Protected Endpoints (Requires Authentication)

### 2. Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

**Response akan seperti:**
```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 3600
}
```

**Simpan token tersebut untuk digunakan pada request selanjutnya!**

### 3. Lihat Profile (Me)
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 4. Create Lead (Protected - Admin Only)
```bash
curl -X POST http://localhost:8000/api/leads \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Ahmad Fauzi",
    "phone": "081234567890",
    "email": "ahmad@example.com",
    "institution": "Universitas Indonesia"
  }'
```

### 5. Get All Leads (Protected)
```bash
curl -X GET http://localhost:8000/api/leads \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 6. Get Single Lead (Protected)
```bash
curl -X GET http://localhost:8000/api/leads/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 7. Update Lead (Protected)
```bash
curl -X PUT http://localhost:8000/api/leads/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Ahmad Fauzi Updated",
    "phone": "081234567899",
    "email": "ahmad.updated@example.com",
    "institution": "Institut Teknologi Bandung"
  }'
```

### 8. Delete Lead (Protected)
```bash
curl -X DELETE http://localhost:8000/api/leads/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## User yang sudah ada (dari seeder):
1. **Admin User**
   - Email: `admin@example.com`
   - Password: `password`

2. **Test User**
   - Email: `test@example.com`
   - Password: `password`

---

## Menjalankan Server
```bash
cd c:\laragon\www\Mine\recruitment\wafa\backend-laravel
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`
