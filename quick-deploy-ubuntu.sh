# Quick VPS Deployment Script
#!/bin/bash

set -e  # Exit on any error

echo "🚀 Laravel Madrasah Management - Ubuntu VPS Deployment"
echo "======================================================="

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if running as root
if [[ $EUID -eq 0 ]]; then
   print_error "This script should not be run as root for security reasons"
   exit 1
fi

# Get domain/IP from user
read -p "Enter your domain name or VPS IP address: " DOMAIN
read -s -p "Enter MySQL root password: " MYSQL_ROOT_PASS
echo
read -s -p "Enter new database password: " DB_PASS
echo

print_status "Starting system update..."
sudo apt-get update && sudo apt-get upgrade -y

print_status "Adding PHP repository..."
sudo apt-get install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt-get update

print_status "Installing required packages..."
sudo apt-get install -y nginx mysql-server php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml \
php8.2-mbstring php8.2-zip php8.2-curl php8.2-gd php8.2-bcmath php8.2-tokenizer \
php8.2-ctype php8.2-json php8.2-fileinfo unzip git curl

print_status "Installing Composer..."
if ! command -v composer &> /dev/null; then
    curl -sS https://getcomposer.org/installer | php
    sudo mv composer.phar /usr/local/bin/composer
    sudo chmod +x /usr/local/bin/composer
else
    print_warning "Composer already installed"
fi

print_status "Setting up database..."
# Create database and user
sudo mysql -u root -p$MYSQL_ROOT_PASS -e "CREATE DATABASE IF NOT EXISTS app_madrasah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -u root -p$MYSQL_ROOT_PASS -e "CREATE USER IF NOT EXISTS 'madrasah_user'@'localhost' IDENTIFIED BY '$DB_PASS';"
sudo mysql -u root -p$MYSQL_ROOT_PASS -e "GRANT ALL PRIVILEGES ON app_madrasah.* TO 'madrasah_user'@'localhost';"
sudo mysql -u root -p$MYSQL_ROOT_PASS -e "FLUSH PRIVILEGES;"

print_status "Creating application directory..."
sudo mkdir -p /var/www/madrasah
sudo chown -R $USER:www-data /var/www/madrasah

print_status "Checking for application files..."
if [ -f "/tmp/app_madrasah.zip" ]; then
    print_status "Extracting application files..."
    cd /var/www/madrasah
    sudo unzip -q /tmp/app_madrasah.zip
    
    # Move files to root if extracted to subdirectory
    if [ -d "app_new" ]; then
        sudo mv app_new/* app_new/.[^.]* . 2>/dev/null || true
        sudo rmdir app_new
    fi
else
    print_error "Application zip file not found at /tmp/app_madrasah.zip"
    print_warning "Please upload your application files first using:"
    print_warning "scp app_madrasah.zip user@$DOMAIN:/tmp/"
    exit 1
fi

print_status "Setting permissions..."
sudo chown -R www-data:www-data /var/www/madrasah
sudo chmod -R 755 /var/www/madrasah
sudo chmod -R 775 /var/www/madrasah/storage
sudo chmod -R 775 /var/www/madrasah/bootstrap/cache

print_status "Installing Laravel dependencies..."
cd /var/www/madrasah
composer install --optimize-autoloader --no-dev --no-interaction

print_status "Setting up Laravel environment..."
if [ -f ".env.production" ]; then
    cp .env.production .env
else
    cp .env.example .env
fi

# Update .env with database credentials
sed -i "s|APP_URL=.*|APP_URL=http://$DOMAIN|" .env
sed -i "s|DB_PASSWORD=.*|DB_PASSWORD=$DB_PASS|" .env

print_status "Generating application key..."
php artisan key:generate --force

print_status "Running database migrations..."
php artisan migrate --force

print_status "Creating storage link..."
php artisan storage:link

print_status "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

print_status "Configuring Nginx..."
sudo tee /etc/nginx/sites-available/madrasah > /dev/null <<EOF
server {
    listen 80;
    server_name $DOMAIN;
    root /var/www/madrasah/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Security headers
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
EOF

# Enable site
sudo ln -sf /etc/nginx/sites-available/madrasah /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default

# Test nginx config
if sudo nginx -t; then
    print_status "Nginx configuration is valid"
    sudo systemctl reload nginx
else
    print_error "Nginx configuration error"
    exit 1
fi

print_status "Starting services..."
sudo systemctl enable nginx php8.2-fpm mysql
sudo systemctl restart nginx php8.2-fpm mysql

print_status "Setting up firewall..."
sudo ufw --force enable
sudo ufw allow 'Nginx Full'
sudo ufw allow 'OpenSSH'

print_status "Creating superadmin account..."
php artisan make:superadmin

print_status "Setting up log rotation..."
sudo tee /etc/logrotate.d/laravel > /dev/null <<EOF
/var/www/madrasah/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    notifempty
    create 644 www-data www-data
    postrotate
        sudo systemctl reload php8.2-fpm
    endscript
}
EOF

print_status "Final permission check..."
sudo chown -R www-data:www-data /var/www/madrasah
sudo chmod -R 755 /var/www/madrasah
sudo chmod -R 775 /var/www/madrasah/storage
sudo chmod -R 775 /var/www/madrasah/bootstrap/cache

echo
echo "🎉 Deployment completed successfully!"
echo "======================================="
echo
print_status "Your application is now available at: http://$DOMAIN"
print_status "Admin panel: http://$DOMAIN/admin"
echo
print_status "Important next steps:"
echo "1. Set up SSL certificate with: sudo certbot --nginx -d $DOMAIN"
echo "2. Configure regular backups"
echo "3. Set up monitoring"
echo "4. Review security settings"
echo
print_warning "Default superadmin credentials were created during setup"
print_warning "Change them immediately after first login!"
echo
print_status "For troubleshooting, check these logs:"
echo "- Laravel: /var/www/madrasah/storage/logs/laravel.log"
echo "- Nginx: /var/log/nginx/error.log"
echo "- PHP: /var/log/php8.2-fpm.log"
echo
