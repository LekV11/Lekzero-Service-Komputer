# API Dokumentasi - Service Komputer

## Base URL
```
http://localhost/service_komputer/api/tiket.php
```

## 📋 Endpoints

### 1. GET - Ambil Semua Tiket
```http
GET /api/tiket.php
```

**Response:**
```json
{
  "status": "success",
  "message": "Data tiket berhasil diambil",
  "total": 2,
  "data": [
    {
      "id": 1,
      "nama_pelanggan": "Azka",
      "keluhan": "Mobo Laptop Short",
      "tanggal_masuk": "2026-02-11",
      "status": "Selesai",
      "teknisi": "Reza"
    },
    {
      "id": 2,
      "nama_pelanggan": "Rika",
      "keluhan": "Ganti pasta laptop",
      "tanggal_masuk": "2026-02-02",
      "status": "Proses",
      "teknisi": "Reza"
    }
  ]
}
```

---

### 2. GET - Ambil Tiket Berdasarkan ID
```http
GET /api/tiket.php?id=1
```

**Response:**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "nama_pelanggan": "Azka",
    "keluhan": "Mobo Laptop Short",
    "tanggal_masuk": "2026-02-11",
    "status": "Selesai",
    "teknisi": "Reza"
  }
}
```

---

### 3. POST - Tambah Tiket Baru
```http
POST /api/tiket.php
Content-Type: application/json

{
  "nama_pelanggan": "Budi",
  "keluhan": "Keyboard tidak berfungsi",
  "tanggal_masuk": "2026-03-04",
  "status": "Pending",
  "teknisi": "Bowo"
}
```

**Response (HTTP 201):**
```json
{
  "status": "success",
  "message": "Tiket berhasil ditambahkan",
  "id": 3
}
```

---

### 4. PUT - Update Tiket
```http
PUT /api/tiket.php?id=1
Content-Type: application/json

{
  "status": "Selesai",
  "teknisi": "Reza"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Tiket berhasil diupdate"
}
```

---

### 5. DELETE - Hapus Tiket
```http
DELETE /api/tiket.php?id=1
```

**Response:**
```json
{
  "status": "success",
  "message": "Tiket berhasil dihapus"
}
```

---

## 🔧 Testing dengan cURL

### GET semua tiket:
```bash
curl http://localhost/service_komputer/api/tiket.php
```

### GET tiket by ID:
```bash
curl http://localhost/service_komputer/api/tiket.php?id=1
```

### POST tiket baru:
```bash
curl -X POST http://localhost/service_komputer/api/tiket.php \
  -H "Content-Type: application/json" \
  -d '{
    "nama_pelanggan": "Budi",
    "keluhan": "Keyboard tidak berfungsi",
    "tanggal_masuk": "2026-03-04",
    "status": "Pending",
    "teknisi": "Bowo"
  }'
```

### PUT update tiket:
```bash
curl -X PUT http://localhost/service_komputer/api/tiket.php?id=1 \
  -H "Content-Type: application/json" \
  -d '{
    "status": "Selesai"
  }'
```

### DELETE tiket:
```bash
curl -X DELETE http://localhost/service_komputer/api/tiket.php?id=1
```

---

## 📊 Status Tiket yang Diizinkan
- `Pending` - Tiket baru, belum ditangani
- `Proses` - Sedang dikerjakan teknisi
- `Selesai` - Perbaikan selesai

---

## ✅ Fitur Keamanan
- ✅ Prepared Statements (prevent SQL Injection)
- ✅ Input Validation
- ✅ CORS Headers
- ✅ Proper HTTP Status Codes
- ✅ JSON Response Format

---

## 🚀 Integrasi dengan Aplikasi Frontend

Ganti file `tambah.php`, `edit.php`, dan `hapus.php` untuk menggunakan API ini melalui AJAX/Fetch.

Contoh dengan Fetch API:
```javascript
// GET semua tiket
fetch('http://localhost/service_komputer/api/tiket.php')
  .then(res => res.json())
  .then(data => console.log(data));

// POST tiket baru
fetch('http://localhost/service_komputer/api/tiket.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    nama_pelanggan: 'Budi',
    keluhan: 'Monitor rusak',
    tanggal_masuk: '2026-03-04',
    status: 'Pending',
    teknisi: 'Reza'
  })
})
.then(res => res.json())
.then(data => console.log(data));
```

