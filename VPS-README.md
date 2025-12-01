# 🚀 VPS Deployment - Aplikasi Madrasah

Panduan lengkap untuk deploy aplikasi Madrasah ke VPS dengan mudah dan aman.

## 📋 Quick Start

### 1. Persiapan VPS
- **OS**: Ubuntu 20.04/22.04 LTS
- **RAM**: Minimal 1GB (Recommended 2GB+)
- **Storage**: Minimal 20GB SSD
- **Domain**: Arahkan A record ke IP VPS

### 2. Setup Fresh VPS
```bash
# Login sebagai root ke VPS
ssh root@your-vps-ip

# Download dan jalankan setup script
wget https://raw.githubusercontent.com/hasnawilatip/app-madrasah/main/setup-vps.sh
chmod +x setup-vps.sh
./setup-vps.sh
```

### 3. Secure MySQL
```bash
sudo mysql_secure_installation
```

### 4. Create Database
```bash
sudo mysql -u root -p
```
```sql
CREATE DATABASE madrasah_db;
CREATE USER 'madrasah_user'@'localhost' IDENTIFIED BY 'password_kuat_123';
GRANT ALL PRIVILEGES ON madrasah_db.* TO 'madrasah_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 5. Upload Aplikasi
```bash
# Method 1: Git Clone
cd /var/www/
sudo git clone https://github.com/hasnawilatip/app-madrasah.git
sudo chown -R www-data:www-data app-madrasah

# Method 2: Upload ZIP
# Upload aplikasi.zip ke /var/www/ lalu extract
sudo unzip aplikasi.zip -d app-madrasah
sudo chown -R www-data:www-data app-madrasah
```

### 6. Deploy Aplikasi
```bash
# Download dan jalankan deploy script
cd /var/www/app-madrasah
wget https://raw.githubusercontent.com/hasnawilatip/app-madrasah/main/deploy-vps.sh
chmod +x deploy-vps.sh
./deploy-vps.sh
```

---

## 🎯 Provider VPS Recommended

| Provider | Spec | Harga/Bulan | Link |
|----------|------|-------------|------|
| **Vultr** | 1GB RAM, 1 Core, 25GB SSD | $2.50 | [vultr.com](https://vultr.com) |
| **DigitalOcean** | 1GB RAM, 1 Core, 25GB SSD | $5 | [digitalocean.com](https://digitalocean.com) |
| **Hostinger VPS** | 1GB RAM, 1 Core, 20GB SSD | Rp 50rb | [hostinger.co.id](https://hostinger.co.id) |
| **Niagahoster VPS** | 1GB RAM, 1 Core, 25GB SSD | Rp 100rb | [niagahoster.co.id](https://niagahoster.co.id) |

---

## 📁 File Structure di VPS

```
/var/www/app-madrasah/
├── app/                    # Laravel app code
├── config/                 # Configuration files
├── database/              # Migrations & seeders
├── public/                # Web accessible files
├── resources/             # Views, assets
├── storage/               # Files, logs, cache
├── vendor/                # Composer dependencies
├── .env                   # Environment configuration
├── composer.json          # PHP dependencies
└── artisan               # Laravel CLI
```

---

## 🔧 Management Commands

### Backup & Restore
```bash
# Full backup
./backup-restore.sh backup

# Backup database only
./backup-restore.sh backup-db

# List backups
./backup-restore.sh list

# Restore from backup
./backup-restore.sh restore /root/backups/full_20250820_140530.tar.gz

# Cleanup old backups (older than 7 days)
./backup-restore.sh cleanup 7
```

### Service Management
```bash
# Restart all services
sudo systemctl restart nginx php8.1-fpm mysql

# Check service status
sudo systemctl status nginx
sudo systemctl status php8.1-fpm
sudo systemctl status mysql

# View logs
sudo tail -f /var/log/nginx/error.log
sudo tail -f /var/www/app-madrasah/storage/logs/laravel.log
```

### Laravel Commands
```bash
cd /var/www/app-madrasah

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Database operations
php artisan migrate --force
php artisan db:seed --force

# Create storage link
php artisan storage:link
```

---

## 🔒 Security Best Practices

### 1. Regular Updates
```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Update Composer dependencies
cd /var/www/app-madrasah
composer update --no-dev
```

### 2. SSL Certificate
```bash
# Install/renew SSL certificate
sudo certbot --nginx -d your-domain.com

# Auto renewal (already set up by script)
sudo crontab -l | grep certbot
```

### 3. Firewall Status
```bash
# Check firewall
sudo ufw status

# Add custom rules if needed
sudo ufw allow from specific.ip.address to any port 22
```

### 4. Security Monitoring
```bash
# Check failed login attempts
sudo grep "Failed password" /var/log/auth.log | tail -10

# Check Fail2Ban status
sudo fail2ban-client status

# View banned IPs
sudo fail2ban-client status sshd
```

---

## 📊 Monitoring & Performance

### System Monitoring
```bash
# System resources
htop

# Disk usage
df -h

# Check memory
free -h

# Network connections
ss -tulpn
```

### Application Monitoring
```bash
# Check PHP processes
ps aux | grep php

# Nginx status
curl http://localhost/nginx_status

# Database connections
mysql -u root -p -e "SHOW PROCESSLIST;"
```

### Performance Optimization
```bash
# Enable OPcache
echo "opcache.enable=1" >> /etc/php/8.1/fpm/conf.d/10-opcache.ini

# Restart PHP-FPM
sudo systemctl restart php8.1-fpm

# Monitor slow queries
mysql -u root -p -e "SET GLOBAL slow_query_log = 'ON';"
```

---

## 🆘 Troubleshooting

### Common Issues

#### 500 Internal Server Error
```bash
# Check Laravel logs
sudo tail -f /var/www/app-madrasah/storage/logs/laravel.log

# Check Nginx logs
sudo tail -f /var/log/nginx/error.log

# Check PHP-FPM logs
sudo tail -f /var/log/php8.1-fpm.log

# Fix permissions
sudo chown -R www-data:www-data /var/www/app-madrasah
sudo chmod -R 775 /var/www/app-madrasah/storage
sudo chmod -R 775 /var/www/app-madrasah/bootstrap/cache
```

#### Database Connection Error
```bash
# Test database connection
mysql -u madrasah_user -p madrasah_db

# Check .env file
cat /var/www/app-madrasah/.env | grep DB_

# Restart MySQL
sudo systemctl restart mysql
```

#### SSL Certificate Issues
```bash
# Check certificate status
sudo certbot certificates

# Renew certificate
sudo certbot renew

# Test SSL
curl -I https://your-domain.com
```

#### File Upload Issues
```bash
# Check upload limits
grep -r "upload_max_filesize\|post_max_size" /etc/php/8.1/

# Check Nginx limits
grep "client_max_body_size" /etc/nginx/conf.d/optimization.conf

# Test file permissions
ls -la /var/www/app-madrasah/storage/app/public/
```

---

## 💡 Tips & Best Practices

### Daily Tasks
- [ ] Monitor system resources (RAM, disk space)
- [ ] Check application logs for errors
- [ ] Verify backup completion
- [ ] Monitor website uptime

### Weekly Tasks
- [ ] Update system packages
- [ ] Review security logs
- [ ] Test backup restore process
- [ ] Check SSL certificate expiry

### Monthly Tasks
- [ ] Full security audit
- [ ] Performance optimization review
- [ ] Database cleanup and optimization
- [ ] Update application dependencies

---

## 📞 Support

Jika mengalami masalah saat deployment:

1. **Check logs first**: Selalu cek log error terlebih dahulu
2. **Search documentation**: Baca troubleshooting guide di atas
3. **Test step by step**: Jalankan setiap command manual untuk debugging
4. **Backup before changes**: Selalu backup sebelum melakukan perubahan besar

---

**🎉 Selamat! Aplikasi Madrasah Anda sudah running di VPS production!**
