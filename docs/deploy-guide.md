# Deploy Laravel ke Shared Hosting (cPanel)

## Persiapan Sebelum Deploy

### 1. Compress Project
```bash
# Di local, buat zip dari project (kecuali folder node_modules dan vendor)
zip -r project-name.zip . -x "node_modules/*" "vendor/*" ".git/*"
```

### 2. Database Export
```bash
# Export database dari phpMyAdmin atau command line
mysqldump -u username -p database_name > database_backup.sql
```

## Langkah Deploy ke cPanel

### 1. Upload Files
1. Login ke cPanel
2. Buka **File Manager**
3. Masuk ke folder `public_html`
4. Upload file `project-name.zip`
5. Extract file zip

### 2. Pindahkan File Laravel
```bash
# Pindahkan isi folder Laravel ke public_html
# Pindahkan folder public Laravel ke public_html
# Pindahkan folder lainnya (app, config, etc) ke LUAR public_html
```

Struktur yang benar:
```
home/username/
├── laravel-app/           # Folder utama Laravel (di luar public_html)
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   └── ...
└── public_html/           # Web root
    ├── index.php          # Dari folder public Laravel
    ├── css/
    ├── js/
    └── ...
```

### 3. Edit index.php
Edit file `public_html/index.php`:
```php
<?php
// Ubah path ke folder Laravel yang benar
require __DIR__.'/../laravel-app/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel-app/bootstrap/app.php';
```

### 4. Setup Database
1. Buat database baru di cPanel → **MySQL Databases**
2. Import file `database_backup.sql`
3. Catat: database name, username, password

### 5. Setup Environment
Buat file `.env` di folder `laravel-app/`:
```env
APP_NAME="Aplikasi Managemen Madrasah"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 6. Install Dependencies & Setup
```bash
# Via Terminal di cPanel atau SSH
cd laravel-app
composer install --optimize-autoloader --no-dev
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

### 7. Set Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 777 storage/logs
```

## 2. **VPS/Cloud Server (Ubuntu)**

### Persiapan Server
```bash
# Update sistem
sudo apt update && sudo apt upgrade -y

# Install PHP 8.1
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-xml php8.1-curl php8.1-zip php8.1-gd -y

# Install Nginx
sudo apt install nginx -y

# Install MySQL
sudo apt install mysql-server -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Setup Database
```bash
sudo mysql
```
```sql
CREATE DATABASE laravel_app;
CREATE USER 'laravel_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON laravel_app.* TO 'laravel_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Deploy Aplikasi
```bash
# Clone atau upload project
cd /var/www
sudo git clone your-repo-url laravel-app
# atau upload via FTP/rsync

# Set ownership
sudo chown -R www-data:www-data laravel-app
sudo chmod -R 755 laravel-app
sudo chmod -R 777 laravel-app/storage
sudo chmod -R 777 laravel-app/bootstrap/cache

# Install dependencies
cd laravel-app
composer install --optimize-autoloader --no-dev
```

### Setup Nginx
```bash
sudo nano /etc/nginx/sites-available/laravel-app
```

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/laravel-app/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    
    charset utf-8;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/laravel-app /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Setup Laravel
```bash
cd /var/www/laravel-app
cp .env.example .env
nano .env
```

Edit file `.env` dengan konfigurasi database dan production settings.

```bash
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 3. **Hosting dengan Git Deploy**

### Setup Git Hook
```bash
# Di server
mkdir /var/www/laravel-app.git
cd /var/www/laravel-app.git
git init --bare

# Buat post-receive hook
nano hooks/post-receive
```

```bash
#!/bin/bash
cd /var/www/laravel-app
git --git-dir=/var/www/laravel-app.git --work-tree=/var/www/laravel-app checkout -f
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo chown -R www-data:www-data /var/www/laravel-app
sudo chmod -R 755 /var/www/laravel-app
sudo chmod -R 777 /var/www/laravel-app/storage
```

```bash
chmod +x hooks/post-receive
```

### Deploy dari Local
```bash
# Tambah remote di project local
git remote add production user@server:/var/www/laravel-app.git

# Deploy
git push production main
```

## 4. **SSL Certificate (HTTPS)**

### Menggunakan Let's Encrypt
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# Generate SSL
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto renewal
sudo crontab -e
# Tambahkan line:
0 12 * * * /usr/bin/certbot renew --quiet
```

## Troubleshooting Umum

### Permission Issues
```bash
sudo chown -R www-data:www-data /var/www/laravel-app
sudo chmod -R 755 /var/www/laravel-app
sudo chmod -R 777 /var/www/laravel-app/storage
sudo chmod -R 777 /var/www/laravel-app/bootstrap/cache
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### File Uploads Issue
Pastikan folder storage/app/public ter-link:
```bash
php artisan storage:link
```

### Database Connection Error
1. Cek kredensial database di `.env`
2. Pastikan database exists
3. Test koneksi: `php artisan tinker` → `DB::connection()->getPdo()`
