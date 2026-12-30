# Tugas 1 & 2 - REST API Wilayah: City dan District

Mata kuliah Pemrograman Web Service, Laravel 13.

- **Nama:** Muhammad Abiyyu Salam
- **NIM:** 24010110085

## Perhitungan Nomor Provinsi

Nomor provinsi = (dua digit terakhir NIM mod 38) + 1

- Dua digit terakhir NIM = 85
- 85 mod 38 = 9
- Nomor provinsi = 9 + 1 = **10, Kepulauan Riau** (kode wilayah 21)

## Daftar Endpoint

Semua URL diawali `/api` dan memakai header `Accept: application/json`.

### City

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /cities | Daftar kota, paginasi 10, urut code | 200 |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi | 200 / 404 |
| GET | /cities/{city} | Detail kota beserta province | 200 / 404 |
| POST | /cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /cities/{city} | Ubah kota | 200 / 422 |
| DELETE | /cities/{city} | Hapus kota (soft delete) | 204 / 409 |

### District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /districts | Daftar kecamatan, paginasi 10, urut code | 200 |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota | 200 / 404 |
| GET | /districts/{district} | Detail kecamatan beserta city | 200 / 404 |
| POST | /districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /districts/{district} | Ubah kecamatan | 200 / 422 |
| DELETE | /districts/{district} | Hapus kecamatan (soft delete) | 204 |

## Tugas 3: JWT dan Hak Akses

### Akun Uji
| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Hak Akses
| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | ✓ | ✓ |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | ✓ |

### Endpoint Restore (khusus admin)
| Method | URL | Keterangan | Status |
|---|---|---|---|
| POST | /api/cities/{id}/restore | Pulihkan kota yang terhapus | 200 / 403 / 404 / 409 |
| POST | /api/districts/{id}/restore | Pulihkan kecamatan yang terhapus | 200 / 403 / 404 / 409 |

- 404 jika ID tidak ada atau datanya tidak sedang terhapus.
- 409 `Province is deleted.` jika provinsi kotanya masih terhapus.
- 409 `City is deleted.` jika kota kecamatannya masih terhapus.

### Contoh Respons Restore
Berhasil (200), `POST /api/cities/{id}/restore` dengan token admin:
```json
{
  "data": {
    "id": 5,
    "province_id": 1,
    "code": "T3.28696",
    "name": "Kota Uji Operator",
    "created_at": "2026-12-20T13:03:49.000000Z",
    "updated_at": "2026-12-20T13:04:38.000000Z"
  }
}
```
Ditolak (409), provinsinya sudah dihapus:
```json
{ 
    "message": "Province is deleted." 
}
```

## Tugas 4: Audit Log, Dokumentasi, dan Pengujian

### Audit Log
Perubahan data province, city, dan district dicatat di `storage/logs/audit-YYYY-MM-DD.log`
(channel `audit`, format JSON, disimpan 90 hari). Pesan log berbentuk `<entitas>.<aksi>`,
misalnya `city.updated`, dengan `user_id`, `id`, dan `changes` (nilai lama dan baru).
Request yang ditolak (401, 403, 404, 409, 422) dan seeder tidak menulis audit log.

Contoh satu baris `city.updated` dari komputer saya:

```json
{"message":"city.updated","context":{"user_id":2,"id":7,"changes":{"name":{"old":"Kota Uji Kecamatan","new":"City Uji PATCH"}}},"level":200,"level_name":"INFO","channel":"local","datetime":"2026-12-28T09:56:28.055538+00:00","extra":{"request_id":"917c2ab1-723a-48b1-a88f-43fde2c0b8fc"}}
```

Hasil `php artisan test` di komputer saya:

![Hasil php artisan test](docs/test-hijau.png)