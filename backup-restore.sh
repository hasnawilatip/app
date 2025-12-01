#!/bin/bash

# 💾 BACKUP & RESTORE SCRIPT - APLIKASI MADRASAH

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="/var/www/app-madrasah"
BACKUP_DIR="/root/backups"
DATE=$(date +%Y%m%d_%H%M%S)

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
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

show_help() {
    echo "🎓 Aplikasi Madrasah - Backup & Restore Tool"
    echo ""
    echo "Usage: $0 [COMMAND] [OPTIONS]"
    echo ""
    echo "Commands:"
    echo "  backup              Create full backup (database + files)"
    echo "  backup-db           Backup database only"
    echo "  backup-files        Backup files only"
    echo "  restore [file]      Restore from backup file"
    echo "  list                List available backups"
    echo "  cleanup [days]      Delete backups older than X days (default: 7)"
    echo "  help                Show this help"
    echo ""
    echo "Examples:"
    echo "  $0 backup"
    echo "  $0 restore /root/backups/full_20250820_140530.tar.gz"
    echo "  $0 cleanup 30"
}

load_env() {
    if [ -f "$APP_DIR/.env" ]; then
        export $(grep -v '^#' $APP_DIR/.env | xargs)
    else
        print_error ".env file not found at $APP_DIR/.env"
        exit 1
    fi
}

backup_database() {
    print_status "Creating database backup..."
    
    if [ -z "$DB_DATABASE" ] || [ -z "$DB_USERNAME" ] || [ -z "$DB_PASSWORD" ]; then
        print_error "Database credentials not found in .env file"
        return 1
    fi
    
    mkdir -p "$BACKUP_DIR"
    
    mysqldump -u"$DB_USERNAME" -p"$DB_PASSWORD" \
        --single-transaction \
        --routines \
        --triggers \
        "$DB_DATABASE" > "$BACKUP_DIR/db_$DATE.sql"
    
    if [ $? -eq 0 ]; then
        print_status "Database backup created: db_$DATE.sql"
        gzip "$BACKUP_DIR/db_$DATE.sql"
        return 0
    else
        print_error "Database backup failed"
        return 1
    fi
}

backup_files() {
    print_status "Creating files backup..."
    mkdir -p "$BACKUP_DIR"
    
    # Backup important files and directories
    tar -czf "$BACKUP_DIR/files_$DATE.tar.gz" \
        -C "$APP_DIR" \
        --exclude="vendor" \
        --exclude="node_modules" \
        --exclude="storage/logs/*.log" \
        --exclude="storage/framework/cache/*" \
        --exclude="storage/framework/sessions/*" \
        --exclude="storage/framework/views/*" \
        . 2>/dev/null
    
    if [ $? -eq 0 ]; then
        print_status "Files backup created: files_$DATE.tar.gz"
        return 0
    else
        print_error "Files backup failed"
        return 1
    fi
}

full_backup() {
    print_status "Starting full backup..."
    
    mkdir -p "$BACKUP_DIR"
    
    # Create temporary directory for this backup
    TEMP_DIR="/tmp/madrasah_backup_$DATE"
    mkdir -p "$TEMP_DIR"
    
    # Backup database
    print_status "Backing up database..."
    if [ -z "$DB_DATABASE" ] || [ -z "$DB_USERNAME" ] || [ -z "$DB_PASSWORD" ]; then
        print_error "Database credentials not found"
        return 1
    fi
    
    mysqldump -u"$DB_USERNAME" -p"$DB_PASSWORD" \
        --single-transaction \
        --routines \
        --triggers \
        "$DB_DATABASE" > "$TEMP_DIR/database.sql"
    
    # Backup files
    print_status "Backing up application files..."
    tar -czf "$TEMP_DIR/application.tar.gz" \
        -C "$APP_DIR" \
        --exclude="vendor" \
        --exclude="node_modules" \
        --exclude="storage/logs/*.log" \
        --exclude="storage/framework/cache/*" \
        --exclude="storage/framework/sessions/*" \
        --exclude="storage/framework/views/*" \
        . 2>/dev/null
    
    # Create backup info file
    cat > "$TEMP_DIR/backup_info.txt" << EOF
Backup Date: $(date)
App Version: $(cd $APP_DIR && php artisan --version 2>/dev/null || echo "Unknown")
PHP Version: $(php -v | head -n1)
Database: $DB_DATABASE
Backup Type: Full Backup
Server: $(hostname)
EOF
    
    # Create final backup archive
    print_status "Creating final backup archive..."
    tar -czf "$BACKUP_DIR/full_$DATE.tar.gz" -C "$TEMP_DIR" .
    
    # Cleanup temp directory
    rm -rf "$TEMP_DIR"
    
    if [ $? -eq 0 ]; then
        print_status "Full backup completed: full_$DATE.tar.gz"
        print_status "Backup size: $(du -h "$BACKUP_DIR/full_$DATE.tar.gz" | cut -f1)"
        return 0
    else
        print_error "Full backup failed"
        return 1
    fi
}

restore_backup() {
    local backup_file="$1"
    
    if [ -z "$backup_file" ]; then
        print_error "Please specify backup file to restore"
        return 1
    fi
    
    if [ ! -f "$backup_file" ]; then
        print_error "Backup file not found: $backup_file"
        return 1
    fi
    
    print_warning "This will overwrite current application and database!"
    read -p "Are you sure? (yes/no): " confirm
    
    if [ "$confirm" != "yes" ]; then
        print_status "Restore cancelled"
        return 0
    fi
    
    # Create temporary directory for extraction
    TEMP_DIR="/tmp/madrasah_restore_$(date +%s)"
    mkdir -p "$TEMP_DIR"
    
    print_status "Extracting backup..."
    tar -xzf "$backup_file" -C "$TEMP_DIR"
    
    # Check if it's a full backup
    if [ -f "$TEMP_DIR/database.sql" ] && [ -f "$TEMP_DIR/application.tar.gz" ]; then
        print_status "Restoring full backup..."
        
        # Stop services
        systemctl stop nginx php8.1-fpm
        
        # Restore database
        print_status "Restoring database..."
        mysql -u"$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" < "$TEMP_DIR/database.sql"
        
        # Backup current application
        mv "$APP_DIR" "${APP_DIR}_backup_$(date +%s)"
        mkdir -p "$APP_DIR"
        
        # Restore application files
        print_status "Restoring application files..."
        tar -xzf "$TEMP_DIR/application.tar.gz" -C "$APP_DIR"
        
        # Set permissions
        chown -R www-data:www-data "$APP_DIR"
        chmod -R 755 "$APP_DIR"
        chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
        
        # Reinstall dependencies
        cd "$APP_DIR"
        composer install --no-dev --optimize-autoloader
        
        # Clear caches
        php artisan config:clear
        php artisan cache:clear
        php artisan view:clear
        
        # Start services
        systemctl start php8.1-fpm nginx
        
    else
        print_error "Invalid backup format"
        rm -rf "$TEMP_DIR"
        return 1
    fi
    
    # Cleanup
    rm -rf "$TEMP_DIR"
    
    print_status "Restore completed successfully!"
}

list_backups() {
    print_status "Available backups in $BACKUP_DIR:"
    echo ""
    
    if [ ! -d "$BACKUP_DIR" ]; then
        print_warning "Backup directory not found"
        return 0
    fi
    
    ls -lah "$BACKUP_DIR"/*.tar.gz "$BACKUP_DIR"/*.sql.gz 2>/dev/null | while read line; do
        echo "  $line"
    done
    
    echo ""
    print_status "Total backup size: $(du -sh "$BACKUP_DIR" 2>/dev/null | cut -f1 || echo "0")"
}

cleanup_backups() {
    local days=${1:-7}
    
    print_status "Cleaning up backups older than $days days..."
    
    if [ ! -d "$BACKUP_DIR" ]; then
        print_warning "Backup directory not found"
        return 0
    fi
    
    find "$BACKUP_DIR" -type f -name "*.tar.gz" -mtime +$days -delete
    find "$BACKUP_DIR" -type f -name "*.sql.gz" -mtime +$days -delete
    
    print_status "Cleanup completed"
}

# Main script logic
case "$1" in
    "backup")
        load_env
        full_backup
        ;;
    "backup-db")
        load_env
        backup_database
        ;;
    "backup-files")
        backup_files
        ;;
    "restore")
        load_env
        restore_backup "$2"
        ;;
    "list")
        list_backups
        ;;
    "cleanup")
        cleanup_backups "$2"
        ;;
    "help"|"--help"|"-h")
        show_help
        ;;
    "")
        show_help
        ;;
    *)
        print_error "Unknown command: $1"
        show_help
        exit 1
        ;;
esac
