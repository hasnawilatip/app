# API Dokumentasi - Yayasan

API untuk mengelola data yayasan secara otomatis atau melalui integrasi dengan sistem lain.

## Base URL

```
/api/yayasan
```

## Endpoints

### 1. Mendapatkan Data Yayasan

**Request**

```
GET /api/yayasan
```

**Response**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "nama": "Yayasan Pendidikan Islam Al-Hidayah",
    "kode": "YPI-123",
    "alamat": "Jl. Pendidikan No. 123",
    "kota": "Jakarta Selatan",
    "provinsi": "DKI Jakarta",
    "telepon": "021-12345678",
    "email": "info@al-hidayah.edu.id",
    "website": "https://www.al-hidayah.edu.id",
    "deskripsi": "Yayasan Pendidikan Islam Al-Hidayah...",
    "visi": "Menjadi lembaga pendidikan Islam terdepan...",
    "misi": "Menyelenggarakan pendidikan Islam berkualitas...",
    "status": true,
    "created_at": "2025-08-04T12:00:00.000000Z",
    "updated_at": "2025-08-04T12:00:00.000000Z",
    "lembagas": [
      {
        "id": 1,
        "yayasan_id": 1,
        "nama": "MI Al-Hidayah",
        "jenis": "MI",
        "status": true
      }
      // ... lembaga lain jika ada
    ]
  }
}
```

### 2. Membuat atau Memperbarui Data Yayasan

**Request**

```
POST /api/yayasan
```

**Body Parameters**

| Parameter | Tipe   | Wajib | Deskripsi                                      |
|-----------|--------|-------|------------------------------------------------|
| nama      | string | Ya    | Nama yayasan                                   |
| kode      | string | Tidak | Kode unik yayasan (akan dibuat otomatis jika kosong) |
| alamat    | string | Ya    | Alamat lengkap yayasan                         |
| kota      | string | Tidak | Kota tempat yayasan berada                     |
| provinsi  | string | Tidak | Provinsi tempat yayasan berada                 |
| telepon   | string | Tidak | Nomor telepon yayasan                          |
| email     | string | Tidak | Alamat email yayasan (harus valid)             |
| website   | string | Tidak | Website yayasan (harus valid URL)              |
| deskripsi | string | Tidak | Deskripsi tentang yayasan                      |
| visi      | string | Tidak | Visi yayasan                                   |
| misi      | string | Tidak | Misi yayasan                                   |
| status    | boolean| Tidak | Status aktif/tidak aktif (default: true)       |

**Response**

```json
{
  "success": true,
  "message": "Data yayasan berhasil dibuat",
  "data": {
    "id": 1,
    "nama": "Yayasan Pendidikan Islam Al-Hidayah",
    "kode": "YPI-123",
    "alamat": "Jl. Pendidikan No. 123",
    "kota": "Jakarta Selatan",
    "provinsi": "DKI Jakarta",
    "telepon": "021-12345678",
    "email": "info@al-hidayah.edu.id",
    "website": "https://www.al-hidayah.edu.id",
    "deskripsi": "Yayasan Pendidikan Islam Al-Hidayah...",
    "visi": "Menjadi lembaga pendidikan Islam terdepan...",
    "misi": "Menyelenggarakan pendidikan Islam berkualitas...",
    "status": true,
    "created_at": "2025-08-04T12:00:00.000000Z",
    "updated_at": "2025-08-04T12:00:00.000000Z"
  }
}
```

## Penggunaan

### Contoh dengan cURL

```bash
# Mendapatkan data yayasan
curl -X GET http://localhost:8000/api/yayasan

# Membuat atau memperbarui data yayasan
curl -X POST http://localhost:8000/api/yayasan \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "Yayasan Pendidikan Islam Al-Hidayah",
    "alamat": "Jl. Pendidikan No. 123",
    "kota": "Jakarta Selatan",
    "provinsi": "DKI Jakarta",
    "telepon": "021-12345678",
    "email": "info@al-hidayah.edu.id",
    "website": "https://www.al-hidayah.edu.id",
    "deskripsi": "Yayasan Pendidikan Islam Al-Hidayah...",
    "visi": "Menjadi lembaga pendidikan Islam terdepan...",
    "misi": "Menyelenggarakan pendidikan Islam berkualitas...",
    "status": true
  }'
```

### Contoh dengan JavaScript (Fetch API)

```javascript
// Mendapatkan data yayasan
fetch('http://localhost:8000/api/yayasan')
  .then(response => response.json())
  .then(data => console.log(data));

// Membuat atau memperbarui data yayasan
fetch('http://localhost:8000/api/yayasan', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    nama: "Yayasan Pendidikan Islam Al-Hidayah",
    alamat: "Jl. Pendidikan No. 123",
    kota: "Jakarta Selatan",
    provinsi: "DKI Jakarta",
    telepon: "021-12345678",
    email: "info@al-hidayah.edu.id",
    website: "https://www.al-hidayah.edu.id",
    deskripsi: "Yayasan Pendidikan Islam Al-Hidayah...",
    visi: "Menjadi lembaga pendidikan Islam terdepan...",
    misi: "Menyelenggarakan pendidikan Islam berkualitas...",
    status: true
  }),
})
  .then(response => response.json())
  .then(data => console.log(data));
```
