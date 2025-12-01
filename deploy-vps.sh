#!/bin/bash

# 🚀 AUTO DEPLOY SCRIPT - APLIKASI MADRASAH
# Jalankan script ini setelah VPS setup selesai

echo "=========================================="
echo "🎓 APLIKASI MADRASAH - AUTO DEPLOYMENT"
echo "=========================================="

# Colors for output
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
   print_error "Jangan jalankan script ini sebagai root!"
   exit 1
fi

# Get user input
read -p "Domain name (contoh: madrasah.example.com): " DOMAIN
read -p "Database name: " DB_NAME
read -p "Database user: " DB_USER
read -s -p "Database password: " DB_PASS
echo
read -p "App URL (https://$DOMAIN): " APP_URL
APP_URL=${APP_URL:-"https://$DOMAIN"}

print_status "Starting deployment for domain: $DOMAIN"

# Create application directory
print_status "Creating application directory..."
sudo mkdir -p /var/www/app-madrasah
cd /var/www/app-madrasah

# Set ownership
sudo chown -R $USER:www-data /var/www/app-madrasah

# Install dependencies if app files exist
if [ -f "composer.json" ]; then
    print_status "Installing PHP dependencies..."
    composer install --no-dev --optimize-autoloader
else
    print_warning "composer.json not found. Please upload your application files first."
fi

# Setup environment file
print_status "Configuring environment..."
if [ ! -f ".env" ]; then
    cp .env.example .env 2>/dev/null || touch .env
fi

# Update .env file
cat > .env << EOF
APP_NAME="Aplikasi Madrasah"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=$APP_URL

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=$DB_NAME
DB_USERNAME=$DB_USER
DB_PASSWORD=$DB_PASS

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="\${APP_NAME}"
EOF

# Generate application key
print_status "Generating application key..."
php artisan key:generate --force

# Run migrations
print_status "Running database migrations..."
php artisan migrate --force

# Create storage link
print_status "Creating storage symbolic link..."
php artisan storage:link

# Optimize application
print_status "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
print_status "Setting file permissions..."
sudo chown -R www-data:www-data /var/www/app-madrasah
sudo chmod -R 755 /var/www/app-madrasah
sudo chmod -R 775 /var/www/app-madrasah/storage
sudo chmod -R 775 /var/www/app-madrasah/bootstrap/cache

# Create Nginx configuration
print_status "Creating Nginx configuration..."
sudo tee /etc/nginx/sites-available/madrasah > /dev/null << EOF
server {
    listen 80;
    server_name $DOMAIN www.$DOMAIN;
    root /var/www/app-madrasah/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    # Security headers
    add_header X-XSS-Protection "1; mode=block";
    add_header Referrer-Policy "strict-origin-when-cross-origin";
    add_header X-Content-Type-Options "nosniff";

    # File upload size
    client_max_body_size 10M;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { 
        access_log off; 
        log_not_found off; 
    }
    
    location = /robots.txt  { 
        access_log off; 
        log_not_found off; 
    }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
        
        # Prevent duplicate headers
        fastcgi_param HTTP_PROXY "";
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static files
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|pdf|zip)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
EOF

# Enable site
print_status "Enabling Nginx site..."
sudo ln -sf /etc/nginx/sites-available/madrasah /etc/nginx/sites-enabled/
sudo nginx -t

if [ $? -eq 0 ]; then
    sudo systemctl reload nginx
    print_status "Nginx configuration successful"
else
    print_error "Nginx configuration failed"
    exit 1
fi

# Install SSL certificate
print_status "Installing SSL certificate..."
sudo certbot --nginx -d $DOMAIN -d www.$DOMAIN --non-interactive --agree-tos --email admin@$DOMAIN

# Create backup script
print_status "Creating backup script..."
sudo tee /root/backup-madrasah.sh > /dev/null << 'EOF'
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/root/backups"
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u DB_USER_PLACEHOLDER -pDB_PASS_PLACEHOLDER DB_NAME_PLACEHOLDER > $BACKUP_DIR/db_$DATE.sql

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/app-madrasah/storage/app/public

# Keep only last 7 days
find $BACKUP_DIR -type f -mtime +7 -delete

echo "Backup completed: $DATE"
EOF

# Replace placeholders in backup script
sudo sed -i "s/DB_USER_PLACEHOLDER/$DB_USER/g" /root/backup-madrasah.sh
sudo sed -i "s/DB_PASS_PLACEHOLDER/$DB_PASS/g" /root/backup-madrasah.sh
sudo sed -i "s/DB_NAME_PLACEHOLDER/$DB_NAME/g" /root/backup-madrasah.sh

sudo chmod +x /root/backup-madrasah.sh

# Setup cron for backup
print_status "Setting up automatic backup..."
(sudo crontab -l 2>/dev/null; echo "0 2 * * * /root/backup-madrasah.sh") | sudo crontab -

# Final status check
print_status "Checking services status..."
sudo systemctl status nginx --no-pager -l
sudo systemctl status php8.1-fpm --no-pager -l
sudo systemctl status mysql --no-pager -l

echo ""
echo "=========================================="
print_status "🎉 DEPLOYMENT COMPLETED!"
echo "=========================================="
echo ""
print_status "Website URL: $APP_URL"
print_status "Admin Panel: $APP_URL/admin"
print_status "Backup script: /root/backup-madrasah.sh"
echo ""
print_warning "NEXT STEPS:"
echo "1. Test website access: $APP_URL"
echo "2. Login to admin panel"
echo "3. Upload aplikasi files jika belum ada"
echo "4. Test semua fitur"
echo ""
print_warning "IMPORTANT FILES:"
echo "- Application: /var/www/app-madrasah"
echo "- Nginx config: /etc/nginx/sites-available/madrasah"
echo "- Environment: /var/www/app-madrasah/.env"
echo "- Logs: /var/www/app-madrasah/storage/logs/"
echo ""
print_status "Deployment script completed successfully!"
