# 🚀 PANDUAN DEPLOY APLIKASI MADRASAH KE VPS

## 📋 PERSIAPAN VPS

### 🎯 Spesifikasi VPS Minimum:
- **RAM**: 1GB (Recommended: 2GB+)
- **Storage**: 20GB SSD
- **OS**: Ubuntu 20.04/22.04 LTS
- **Bandwidth**: Unlimited
- **CPU**: 1 Core (Recommended: 2 Core+)

### 🏢 Provider VPS Recommended (Indonesia):
1. **DigitalOcean** - $5/bulan (~Rp 75rb)
2. **Vultr** - $2.50/bulan (~Rp 38rb)
3. **Hostinger VPS** - Rp 50rb/bulan
4. **Niagahoster VPS** - Rp 100rb/bulan
5. **DomaiNesia VPS** - Rp 75rb/bulan

---

## 🔧 SETUP SERVER (Ubuntu)

### Step 1: Update System
```bash
sudo apt update && sudo apt upgrade -y
```

### Step 2: Install Requirements
```bash
# Install PHP 8.1+
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install -y php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-gd php8.1-curl php8.1-zip php8.1-mbstring php8.1-bcmath php8.1-intl

# Install Nginx
sudo apt install -y nginx

# Install MySQL
sudo apt install -y mysql-server

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js & NPM
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Install Git
sudo apt install -y git unzip
```

### Step 3: Configure MySQL
```bash
sudo mysql_secure_installation

# Buat database
sudo mysql -u root -p
```

```sql
CREATE DATABASE madrasah_db;
CREATE USER 'madrasah_user'@'localhost' IDENTIFIED BY 'password_kuat_123';
GRANT ALL PRIVILEGES ON madrasah_db.* TO 'madrasah_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 📤 UPLOAD APLIKASI

### Method 1: Git Clone (Recommended)
```bash
cd /var/www/
sudo git clone https://github.com/hasnawilatip/app-madrasah.git
sudo chown -R www-data:www-data app-madrasah
cd app-madrasah
```

### Method 2: Upload Manual
```bash
# Di komputer lokal, buat zip tanpa folder berikut:
# - node_modules/
# - vendor/
# - .git/
# - storage/logs/

# Upload via SCP/SFTP ke /var/www/app-madrasah
```

---

## ⚙️ KONFIGURASI APLIKASI

### Step 1: Install Dependencies
```bash
cd /var/www/app-madrasah

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node dependencies (jika ada)
npm install
npm run build
```

### Step 2: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Edit konfigurasi
nano .env
```

```env
APP_NAME="Aplikasi Madrasah"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=madrasah_db
DB_USERNAME=madrasah_user
DB_PASSWORD=password_kuat_123

# Email Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### Step 3: Generate Key & Setup
```bash
# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Seed database (jika ada)
php artisan db:seed --force

# Create storage link
php artisan storage:link

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## 🌐 KONFIGURASI NGINX

### Create Nginx Config
```bash
sudo nano /etc/nginx/sites-available/madrasah
```

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/app-madrasah/public;

    add_header X-Frame-Options "SAMEORIGIN";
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
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Security headers
    add_header X-XSS-Protection "1; mode=block";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    # File upload size
    client_max_body_size 10M;
}
```

### Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/madrasah /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 🔒 SSL CERTIFICATE (Let's Encrypt)

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Get SSL Certificate
sudo certbot --nginx -d your-domain.com -d www.your-domain.com

# Auto renewal
sudo crontab -e
# Add line: 0 12 * * * /usr/bin/certbot renew --quiet
```

---

## 🔥 FIREWALL & SECURITY

```bash
# Configure UFW
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable

# Disable unused services
sudo systemctl disable apache2 2>/dev/null || true

# Secure MySQL
sudo mysql -u root -p -e "DELETE FROM mysql.user WHERE User='';"
sudo mysql -u root -p -e "DROP DATABASE IF EXISTS test;"
```

---

## 📊 MONITORING & MAINTENANCE

### Create Backup Script
```bash
sudo nano /root/backup-madrasah.sh
```

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/root/backups"
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u madrasah_user -ppassword_kuat_123 madrasah_db > $BACKUP_DIR/db_$DATE.sql

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/app-madrasah/storage/app/public

# Keep only last 7 days
find $BACKUP_DIR -type f -mtime +7 -delete

echo "Backup completed: $DATE"
```

```bash
chmod +x /root/backup-madrasah.sh

# Schedule daily backup
sudo crontab -e
# Add: 0 2 * * * /root/backup-madrasah.sh
```

---

## 🧪 TESTING & GO LIVE

### Step 1: Test Website
1. Akses domain di browser
2. Test login superadmin
3. Test upload file (hero slides)
4. Test semua fitur utama

### Step 2: Performance Check
```bash
# Check PHP-FPM status
sudo systemctl status php8.1-fpm

# Check Nginx status
sudo systemctl status nginx

# Check MySQL status
sudo systemctl status mysql

# Monitor logs
sudo tail -f /var/log/nginx/error.log
sudo tail -f /var/www/app-madrasah/storage/logs/laravel.log
```

---

## 💰 ESTIMASI BIAYA BULANAN

| Provider | Spec | Harga |
|----------|------|-------|
| Vultr | 1GB RAM, 1 Core | $2.50 (~Rp 38rb) |
| DigitalOcean | 1GB RAM, 1 Core | $5 (~Rp 75rb) |
| Hostinger VPS | 1GB RAM | Rp 50rb |
| Domain .com | | Rp 150rb/tahun |

**Total: ~Rp 50-100rb/bulan + domain**

---

## 🆘 TROUBLESHOOTING

### Common Issues:
1. **500 Error**: Check `storage/logs/laravel.log`
2. **Permission Issues**: `sudo chown -R www-data:www-data /var/www/app-madrasah`
3. **Database Connection**: Verify `.env` database credentials
4. **File Upload Issues**: Check `client_max_body_size` in Nginx

### Support Commands:
```bash
# Restart services
sudo systemctl restart nginx php8.1-fpm mysql

# Clear Laravel cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Check disk space
df -h

# Check memory usage
free -h
```

---

**🎉 Aplikasi Madrasah siap production di VPS!**
