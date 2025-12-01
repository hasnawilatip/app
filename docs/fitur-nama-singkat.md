# Fitur Nama Singkat Lembaga

## Deskripsi
Fitur ini memungkinkan admin lembaga untuk mengatur nama singkat yang akan ditampilkan di sebelah logo pada header dashboard.

## Cara Menggunakan

### 1. Akses Pengaturan
- Login sebagai admin lembaga
- Masuk ke menu **Pengaturan** > **Pengaturan Umum**
- Scroll ke bagian **Tampilan Logo & Nama**

### 2. Mengatur Nama Singkat
- Isi field **Nama Singkat Lembaga** dengan nama singkat yang diinginkan
- Contoh: `MI Al-Hidayah`, `MTs Unggulan`, `MA Baitul Hikmah`
- Maksimal 50 karakter
- Kosongkan jika ingin menampilkan logo saja tanpa teks

### 3. Simpan Pengaturan
- Klik tombol **Simpan Pengaturan Umum**
- Nama singkat akan langsung ditampilkan di header dashboard

## Contoh Tampilan

### Dengan Nama Singkat
```
[LOGO] MI Al-Hidayah
```

### Tanpa Nama Singkat (kosong)
```
[LOGO]
```

## Fitur Teknis

### Database
- Kolom: `nama_singkat` di tabel `lembaga`
- Tipe: VARCHAR(50), nullable
- Default: NULL (kosong)

### Controller
- `App\Http\Controllers\Lembaga\SettingsController@updateGeneral`
- Route: `PUT /lembaga/{lembaga}/settings/general`

### View
- Form: `resources/views/lembaga/settings/index.blade.php` (tab General)
- Layout: `resources/views/layouts/app_sneat_lembaga.blade.php`

### Model
- `App\Models\Lembaga`
- Field `nama_singkat` ditambahkan ke `$fillable`

## Migration
```bash
php artisan migrate
```

File migration: `2025_08_07_062204_add_nama_singkat_to_lembaga_table.php`

## Validasi
- Opsional (nullable)
- Maksimal 50 karakter
- String

## Update Data Existing
Untuk update data lembaga yang sudah ada:
```bash
php artisan db:seed --class=UpdateLembagaNamaSingkatSeeder
```

## Troubleshooting

### Nama singkat tidak muncul di header
1. Pastikan sudah disimpan dengan benar di pengaturan
2. Refresh halaman browser
3. Check apakah field `nama_singkat` di database terisi

### Form tidak bisa disimpan
1. Pastikan user memiliki role `admin_lembaga`
2. Check validasi form (maksimal 50 karakter)
3. Pastikan route dan controller berfungsi dengan baik

## Testing
Untuk testing fitur (development only):
- Akses `/test-nama-singkat` di browser
- Test form update nama singkat
- Check perubahan di database dan tampilan
