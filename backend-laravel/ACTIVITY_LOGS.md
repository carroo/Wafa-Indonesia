# Activity Logs

## Overview
Sistem Activity Logs merekam semua aktivitas yang dilakukan oleh user dalam aplikasi. Setiap aktivitas tercatat dengan detail termasuk:
- User yang melakukan aktivitas
- Jenis aktivitas (action)
- Model/data yang diakses
- Perubahan data (before/after)
- IP Address & User Agent
- Timestamp

## Jenis Aktivitas yang Direkam

### 1. **Login**
Tercatat saat user berhasil login
```json
{
    "action": "login",
    "description": "User logged in"
}
```

### 2. **Logout**
Tercatat saat user logout
```json
{
    "action": "logout",
    "description": "User logged out"
}
```

### 3. **Create**
Tercatat saat membuat data baru (Lead, dll)
```json
{
    "action": "create",
    "model_type": "Lead",
    "model_id": 1,
    "description": "Created Lead with ID 1",
    "changes": {
        "new": {
            "name": "Ahmad Fauzi",
            "phone": "081234567890",
            "email": "ahmad@example.com",
            "institution": "Universitas Indonesia"
        }
    }
}
```

### 4. **Update**
Tercatat saat mengupdate data dengan perubahan before/after
```json
{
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
    }
}
```

### 5. **Delete**
Tercatat saat menghapus data
```json
{
    "action": "delete",
    "model_type": "Lead",
    "model_id": 1,
    "description": "Deleted Lead with ID 1",
    "changes": {
        "deleted": {
            "id": 1,
            "name": "Ahmad Fauzi",
            "phone": "081234567890",
            "email": "ahmad@example.com",
            "institution": "Universitas Indonesia"
        }
    }
}
```

## Struktur Tabel

```sql
activity_logs
├── id (bigint, primary key)
├── user_id (bigint, nullable, foreign key to users)
├── action (string) - login, logout, create, update, delete
├── model_type (string, nullable) - Lead, User, etc
├── model_id (bigint, nullable) - ID dari model
├── description (text, nullable) - Deskripsi aktivitas
├── changes (json, nullable) - Data perubahan
├── ip_address (string, nullable) - IP address user
├── user_agent (text, nullable) - User agent browser
├── created_at (timestamp)
└── updated_at (timestamp)
```

## Cara Menggunakan

### Di Controller

Gunakan trait `LogsActivity` di controller Anda:

```php
use App\Traits\LogsActivity;

class YourController extends Controller
{
    use LogsActivity;
    
    // Contoh logging create
    public function store(Request $request)
    {
        $data = Model::create($request->all());
        
        $this->logCreate('ModelName', $data->id, $data->toArray());
        
        return response()->json($data);
    }
    
    // Contoh logging update
    public function update(Request $request, $id)
    {
        $data = Model::find($id);
        $oldData = $data->toArray();
        
        $data->update($request->all());
        
        $this->logUpdate('ModelName', $id, $oldData, $data->fresh()->toArray());
        
        return response()->json($data);
    }
    
    // Contoh logging delete
    public function destroy($id)
    {
        $data = Model::find($id);
        $dataArray = $data->toArray();
        
        $data->delete();
        
        $this->logDelete('ModelName', $id, $dataArray);
        
        return response()->json(['message' => 'Deleted']);
    }
}
```

## API Endpoints

### 1. List All Logs
```
GET /api/activity-logs
```

### 2. Filter Logs
```
GET /api/activity-logs?action=create
GET /api/activity-logs?user_id=1
GET /api/activity-logs?model_type=Lead
GET /api/activity-logs?start_date=2026-02-01&end_date=2026-02-15
```

### 3. Get Single Log
```
GET /api/activity-logs/{id}
```

### 4. Get Statistics
```
GET /api/activity-logs/statistics
```

## Keamanan

- Semua endpoint activity logs dilindungi oleh JWT authentication
- Hanya admin yang bisa mengakses activity logs
- Activity logs tidak bisa dihapus atau dimodifikasi (read-only)
- `user_id` bisa null jika aktivitas dilakukan oleh sistem

## Tips

1. **Gunakan untuk Audit Trail**: Track semua perubahan data penting
2. **Monitor User Activity**: Lihat aktivitas suspicious
3. **Debugging**: Helpful untuk debugging perubahan data
4. **Compliance**: Memenuhi requirement audit dan compliance
