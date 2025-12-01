#!/bin/bash

# 🔧 VPS SETUP SCRIPT - FRESH UBUNTU SERVER  
# Jalankan script ini di fresh Ubuntu VPS
# Updated: 2025-08-20

echo "=========================================="
echo "🛠️  VPS SETUP - APLIKASI MADRASAH"
echo "=========================================="

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${BLUE}[STEP]${NC} $1"
}

# Check if running as root or with sudo
if [[ $EUID -ne 0 ]]; then
   print_error "Script ini harus dijalankan sebagai root atau dengan sudo"
   exit 1
fi

print_header "1. System Update & Upgrade"
apt update && apt upgrade -y

print_header "2. Install Basic Tools"
apt install -y software-properties-common curl wget git unzip zip htop nano vim ufw fail2ban

print_header "3. Add PHP Repository"
add-apt-repository ppa:ondrej/php -y
apt update

print_header "4. Install PHP 8.1 & Extensions"
apt install -y php8.1 \
    php8.1-fpm \
    php8.1-mysql \
    php8.1-xml \
    php8.1-gd \
    php8.1-curl \
    php8.1-zip \
    php8.1-mbstring \
    php8.1-bcmath \
    php8.1-intl \
    php8.1-soap \
    php8.1-sqlite3 \
    php8.1-imagick \
    php8.1-redis

print_header "5. Install Nginx"
apt install -y nginx

print_header "6. Install MySQL Server"
apt install -y mysql-server

print_header "7. Install Composer"
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer

print_header "8. Install Node.js & NPM"
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs

print_header "9. Install Certbot for SSL"
apt install -y certbot python3-certbot-nginx

print_header "10. Configure PHP"
# PHP Configuration
cat > /etc/php/8.1/fpm/conf.d/99-custom.ini << EOF
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
max_input_vars = 3000
memory_limit = 256M
EOF

# Restart PHP-FPM
systemctl restart php8.1-fpm

print_header "11. Configure Nginx"
# Remove default site
rm -f /etc/nginx/sites-enabled/default

# Basic Nginx optimization
cat > /etc/nginx/conf.d/optimization.conf << EOF
# Basic optimization
client_max_body_size 10M;
client_body_timeout 60;
client_header_timeout 60;
keepalive_timeout 65;
send_timeout 60;
server_tokens off;

# Gzip compression
gzip on;
gzip_vary on;
gzip_min_length 1024;
gzip_proxied any;
gzip_comp_level 6;
gzip_types
    text/plain
    text/css
    text/xml
    text/javascript
    application/json
    application/javascript
    application/xml+rss
    application/atom+xml
    image/svg+xml;
EOF

systemctl restart nginx

print_header "12. Secure MySQL Installation"
print_warning "Jalankan mysql_secure_installation setelah script selesai!"

print_header "13. Configure Firewall"
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable

print_header "14. Configure Fail2Ban"
cat > /etc/fail2ban/jail.local << EOF
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 3

[sshd]
enabled = true
port = ssh
filter = sshd
logpath = /var/log/auth.log
maxretry = 3

[nginx-http-auth]
enabled = true
filter = nginx-http-auth
port = http,https
logpath = /var/log/nginx/error.log

[nginx-limit-req]
enabled = true
filter = nginx-limit-req
port = http,https
logpath = /var/log/nginx/error.log
maxretry = 10
EOF

systemctl restart fail2ban

print_header "15. Create Swap File (if RAM < 2GB)"
TOTAL_MEM=$(free -m | awk 'NR==2{print $2}')
if [ $TOTAL_MEM -lt 2000 ]; then
    print_status "Creating 1GB swap file..."
    fallocate -l 1G /swapfile
    chmod 600 /swapfile
    mkswap /swapfile
    swapon /swapfile
    echo '/swapfile none swap sw 0 0' >> /etc/fstab
fi

print_header "16. Setup Log Rotation"
cat > /etc/logrotate.d/madrasah << EOF
/var/www/app-madrasah/storage/logs/*.log {
    daily
    missingok
    rotate 7
    compress
    delaycompress
    notifempty
    create 0644 www-data www-data
}
EOF

print_header "17. Enable Services"
systemctl enable nginx
systemctl enable php8.1-fpm
systemctl enable mysql
systemctl enable fail2ban

print_header "18. Create Application User"
if ! id "madrasah" &>/dev/null; then
    useradd -m -s /bin/bash madrasah
    usermod -aG www-data madrasah
    print_status "User 'madrasah' created"
fi

print_header "19. Create Basic Directory Structure"
mkdir -p /var/www/app-madrasah
chown -R www-data:www-data /var/www/app-madrasah

print_header "20. Install Additional Security Tools"
apt install -y rkhunter chkrootkit

# Configure automatic security updates
cat > /etc/apt/apt.conf.d/20auto-upgrades << EOF
APT::Periodic::Update-Package-Lists "1";
APT::Periodic::Download-Upgradeable-Packages "1";
APT::Periodic::AutocleanInterval "7";
APT::Periodic::Unattended-Upgrade "1";
EOF

apt install -y unattended-upgrades

print_header "21. Final System Check"
print_status "Checking installed services..."

services=("nginx" "php8.1-fpm" "mysql" "fail2ban")
for service in "${services[@]}"; do
    if systemctl is-active --quiet $service; then
        print_status "✅ $service is running"
    else
        print_warning "❌ $service is not running"
    fi
done

# Display system information
echo ""
echo "=========================================="
print_status "🎉 VPS SETUP COMPLETED!"
echo "=========================================="
echo ""
print_status "System Information:"
echo "- OS: $(lsb_release -d | cut -f2)"
echo "- PHP: $(php -v | head -n1)"
echo "- Nginx: $(nginx -v 2>&1)"
echo "- MySQL: $(mysql -V)"
echo "- Composer: $(composer -V | head -n1)"
echo "- Node.js: $(node -v)"
echo "- NPM: $(npm -v)"
echo ""
print_warning "NEXT STEPS:"
echo "1. Secure MySQL: sudo mysql_secure_installation"
echo "2. Create database and user"
echo "3. Upload aplikasi files ke /var/www/app-madrasah"
echo "4. Jalankan script deploy-vps.sh"
echo ""
print_warning "IMPORTANT COMMANDS:"
echo "- Check logs: sudo tail -f /var/log/nginx/error.log"
echo "- Restart services: sudo systemctl restart nginx php8.1-fpm mysql"
echo "- Check firewall: sudo ufw status"
echo "- Monitor system: htop"
echo ""
print_status "VPS setup completed successfully!"
print_warning "Reboot recommended: sudo reboot"
