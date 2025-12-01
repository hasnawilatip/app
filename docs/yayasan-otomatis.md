# Panduan Otomatisasi Data Yayasan

Sistem ini dilengkapi dengan fitur untuk membuat data yayasan secara otomatis menggunakan beberapa cara:

## 1. Menggunakan Command Line

Command `yayasan:create` memungkinkan admin untuk membuat atau memperbarui data yayasan dengan cepat melalui terminal:

```bash
php artisan yayasan:create
```

Command ini akan memeriksa apakah sudah ada data yayasan di database:
- Jika belum ada, akan membuat data baru
- Jika sudah ada, akan menawarkan untuk memperbarui data yang ada

Anda juga bisa langsung memberikan parameter:

```bash
php artisan yayasan:create "Nama Yayasan" "Alamat Lengkap" "Kota" "Provinsi" "Telepon" "Email"
```

## 2. Menggunakan Database Seeder

Anda juga bisa menggunakan database seeder untuk mengisi data yayasan secara otomatis:

```bash
php artisan db:seed --class=YayasanSeeder
```

Seeder ini akan membuat data yayasan jika belum ada di database.

## 3. Melalui UI Admin

Admin dapat mengelola data yayasan melalui menu:
- Admin > Profil Yayasan > Edit Profil

## Penjelasan Migration

File migration `add_columns_to_yayasan_table.php` menambahkan kolom-kolom yang dibutuhkan ke tabel yayasan:

- `kode`: Kode unik yayasan
- `kota`: Kota tempat yayasan berada
- `provinsi`: Provinsi tempat yayasan berada
- `website`: Website resmi yayasan
- `deskripsi`: Deskripsi tentang yayasan

File ini juga mengubah nama kolom `phone` menjadi `telepon` untuk konsistensi bahasa Indonesia.
