# API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication
Menggunakan JWT (JSON Web Token). Setelah login, gunakan token yang diberikan di header:
```
Authorization: Bearer {your-token}
```

---

## Auth Endpoints

### 1. Login
**POST** `/api/auth/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "bearer",
    "expires_in": 3600
}
```

---

### 2. Get User Profile
**GET** `/api/auth/me`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2026-02-15T10:00:00.000000Z",
    "updated_at": "2026-02-15T10:00:00.000000Z"
}
```

---

### 3. Logout
**POST** `/api/auth/logout`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "message": "Successfully logged out"
}
```

---

### 4. Refresh Token
**POST** `/api/auth/refresh`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "bearer",
    "expires_in": 3600
}
```

---

## Public Endpoints (No Authentication Required)

### Register Lead from Landing Page
**POST** `/api/leads/register`

**Description:** Endpoint public untuk form pendaftaran di landing page. Tidak memerlukan autentikasi.

**Request Body:**
```json
{
    "name": "Ahmad Fauzi",
    "phone": "081234567890",
    "email": "ahmad@example.com",
    "institution": "Universitas Indonesia"
}
```

**Response (Success - 201):**
```json
{
    "success": true,
    "message": "Thank you for registering! We will contact you soon.",
    "data": {
        "id": 1,
        "name": "Ahmad Fauzi",
        "phone": "081234567890",
        "email": "ahmad@example.com",
        "institution": "Universitas Indonesia",
        "created_at": "2026-02-15T10:00:00.000000Z",
        "updated_at": "2026-02-15T10:00:00.000000Z"
    }
}
```

**Response (Validation Error - 422):**
```json
{
    "success": false,
    "errors": {
        "email": ["The email field is required."],
        "name": ["The name field is required."]
    }
}
```

---

## Lead Endpoints (Protected - Requires Authentication)

### 1. Get All Leads
**GET** `/api/leads`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "name": "Ahmad Fauzi",
                "phone": "081234567890",
                "email": "ahmad@example.com",
                "institution": "Universitas Indonesia",
                "created_at": "2026-02-15T10:00:00.000000Z",
                "updated_at": "2026-02-15T10:00:00.000000Z"
            }
        ],
        "per_page": 10,
        "total": 1
    }
}
```

---

### 2. Create Lead
**POST** `/api/leads`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "name": "Ahmad Fauzi",
    "phone": "081234567890",
    "email": "ahmad@example.com",
    "institution": "Universitas Indonesia"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Lead created successfully",
    "data": {
        "id": 1,
        "name": "Ahmad Fauzi",
        "phone": "081234567890",
        "email": "ahmad@example.com",
        "institution": "Universitas Indonesia",
        "created_at": "2026-02-15T10:00:00.000000Z",
        "updated_at": "2026-02-15T10:00:00.000000Z"
    }
}
```

---

### 3. Get Single Lead
**GET** `/api/leads/{id}`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Ahmad Fauzi",
        "phone": "081234567890",
        "email": "ahmad@example.com",
        "institution": "Universitas Indonesia",
        "created_at": "2026-02-15T10:00:00.000000Z",
        "updated_at": "2026-02-15T10:00:00.000000Z"
    }
}
```

---

### 4. Update Lead
**PUT/PATCH** `/api/leads/{id}`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "name": "Ahmad Fauzi Updated",
    "phone": "081234567899",
    "email": "ahmad.updated@example.com",
    "institution": "Institut Teknologi Bandung"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Lead updated successfully",
    "data": {
        "id": 1,
        "name": "Ahmad Fauzi Updated",
        "phone": "081234567899",
        "email": "ahmad.updated@example.com",
        "institution": "Institut Teknologi Bandung",
        "created_at": "2026-02-15T10:00:00.000000Z",
        "updated_at": "2026-02-15T10:30:00.000000Z"
    }
}
```

---

### 5. Delete Lead
**DELETE** `/api/leads/{id}`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "success": true,
    "message": "Lead deleted successfully"
}
```

---

## Activity Log Endpoints (Protected - Requires Authentication)

### 1. Get All Activity Logs
**GET** `/api/activity-logs`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Query Parameters (Optional):**
- `action` - Filter by action (login, logout, create, update, delete)
- `user_id` - Filter by user ID
- `model_type` - Filter by model type (Lead, User)
- `start_date` - Filter from date (YYYY-MM-DD)
- `end_date` - Filter to date (YYYY-MM-DD)
- `per_page` - Items per page (default: 15)

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "user_id": 1,
                "action": "create",
                "model_type": "Lead",
                "model_id": 1,
                "description": "Created Lead with ID 1",
                "changes": {
                    "new": {
                        "name": "Ahmad Fauzi",
                        "email": "ahmad@example.com"
                    }
                },
                "ip_address": "127.0.0.1",
                "user_agent": "Mozilla/5.0...",
                "created_at": "2026-02-15T10:00:00.000000Z",
                "updated_at": "2026-02-15T10:00:00.000000Z",
                "user": {
                    "id": 1,
                    "name": "Admin User",
                    "email": "admin@example.com"
                }
            }
        ],
        "per_page": 15,
        "total": 1
    }
}
```

---

### 2. Get Single Activity Log
**GET** `/api/activity-logs/{id}`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "user_id": 1,
        "action": "update",
        "model_type": "Lead",
        "model_id": 1,
        "description": "Updated Lead with ID 1",
        "changes": {
            "old": {
                "name": "Ahmad Fauzi",
                "email": "ahmad@example.com"
            },
            "new": {
                "name": "Ahmad Fauzi Updated",
                "email": "ahmad.updated@example.com"
            }
        },
        "ip_address": "127.0.0.1",
        "user_agent": "Mozilla/5.0...",
        "created_at": "2026-02-15T10:00:00.000000Z",
        "updated_at": "2026-02-15T10:00:00.000000Z",
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@example.com"
        }
    }
}
```

---

### 3. Get Activity Statistics
**GET** `/api/activity-logs/statistics`

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "total_activities": 100,
        "today_activities": 15,
        "by_action": {
            "login": 20,
            "logout": 18,
            "create": 25,
            "update": 22,
            "delete": 15
        },
        "by_user": [
            {
                "user": "Admin User",
                "count": 60
            },
            {
                "user": "Test User",
                "count": 40
            }
        ]
    }
}
```

---

## Error Responses

### Validation Error (422)
```json
{
    "success": false,
    "errors": {
        "email": ["The email field is required."]
    }
}
```

### Unauthorized (401)
```json
{
    "error": "Unauthorized"
}
```

### Not Found (404)
```json
{
    "success": false,
    "message": "Lead not found"
}
```
