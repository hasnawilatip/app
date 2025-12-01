#!/bin/bash

# Deploy Script for Ubuntu VPS
# Laravel Madrasah Management System

echo "🚀 Starting deployment to Ubuntu VPS..."

# Update system packages
echo "📦 Updating system packages..."
sudo apt update && sudo apt upgrade -y

# Install required packages
echo "🔧 Installing required packages..."
sudo apt install -y nginx mysql-server php8.2 php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-zip php8.2-curl php8.2-gd php8.2-bcmath php8.2-tokenizer php8.2-ctype php8.2-json php8.2-fileinfo unzip git curl

# Install Composer
echo "🎵 Installing Composer..."
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Setup MySQL
echo "🗄️ Setting up MySQL..."
sudo mysql_secure_installation

# Create database and user
echo "📊 Creating database..."
sudo mysql -e "CREATE DATABASE IF NOT EXISTS app_madrasah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER IF NOT EXISTS 'madrasah_user'@'localhost' IDENTIFIED BY 'StrongPassword123!';"
sudo mysql -e "GRANT ALL PRIVILEGES ON app_madrasah.* TO 'madrasah_user'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"

# Setup Laravel application
echo "🐘 Setting up Laravel application..."
cd /var/www/html

# Remove default nginx files
sudo rm -rf /var/www/html/*

# Extract application (assume app files are in /tmp/app_madrasah.zip)
if [ -f "/tmp/app_madrasah.zip" ]; then
    sudo unzip -q /tmp/app_madrasah.zip -d /var/www/html/
    cd /var/www/html
else
    echo "❌ Application zip file not found at /tmp/app_madrasah.zip"
    echo "Please upload your application files first"
    exit 1
fi

# Install dependencies
echo "📚 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

# Set permissions
echo "🔐 Setting permissions..."
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 755 /var/www/html
sudo chmod -R 775 /var/www/html/storage
sudo chmod -R 775 /var/www/html/bootstrap/cache

# Create .env file
echo "⚙️ Setting up environment..."
cp .env.example .env

# Update .env for production
sed -i 's/APP_ENV=local/APP_ENV=production/' .env
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=app_madrasah/' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME=madrasah_user/' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=StrongPassword123!/' .env

# Generate application key
php artisan key:generate

# Run migrations
echo "🔄 Running database migrations..."
php artisan migrate --force

# Cache optimization
echo "⚡ Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Setup Nginx
echo "🌐 Configuring Nginx..."
sudo tee /etc/nginx/sites-available/madrasah > /dev/null <<EOF
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.html index.htm index.php;

    charset utf-8;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

# Enable site
sudo ln -sf /etc/nginx/sites-available/madrasah /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default

# Test nginx configuration
sudo nginx -t

# Restart services
echo "🔄 Restarting services..."
sudo systemctl restart nginx
sudo systemctl restart php8.2-fpm

# Enable services
sudo systemctl enable nginx
sudo systemctl enable php8.2-fpm
sudo systemctl enable mysql

# Setup SSL (Let's Encrypt) - Optional
echo "🔒 SSL Setup (Optional)..."
echo "To enable SSL, run:"
echo "sudo apt install certbot python3-certbot-nginx"
echo "sudo certbot --nginx -d your-domain.com"

echo "✅ Deployment completed!"
echo ""
echo "🌐 Your application should be accessible at: http://your-server-ip"
echo ""
echo "📋 Next steps:"
echo "1. Update your domain DNS to point to your VPS IP"
echo "2. Replace 'your-domain.com' in nginx config with your actual domain"
echo "3. Setup SSL certificate with Let's Encrypt"
echo "4. Create superadmin user: php artisan make:superadmin"
echo ""
echo "🔑 Database Details:"
echo "Database: app_madrasah"
echo "User: madrasah_user"
echo "Password: StrongPassword123!"
