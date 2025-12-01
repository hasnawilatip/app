# Deployment Checklist

## Pre-Deployment ✅

### Code Preparation
- [ ] All features tested locally
- [ ] Code committed to version control (Git)
- [ ] Database migrations created and tested
- [ ] Environment-specific configurations ready
- [ ] Dependencies updated and tested
- [ ] Remove debug code and console.log statements
- [ ] Update version number/changelog

### Security Check
- [ ] All sensitive data moved to .env file
- [ ] APP_DEBUG=false for production
- [ ] Strong database passwords
- [ ] File permissions reviewed
- [ ] Remove test routes and debug routes
- [ ] SQL injection protection verified
- [ ] XSS protection enabled

### Performance Optimization
- [ ] Images optimized and compressed
- [ ] CSS/JS minified (if applicable)
- [ ] Database queries optimized
- [ ] Caching strategy implemented
- [ ] Large files moved to cloud storage (optional)

## During Deployment ✅

### Server Setup
- [ ] Server meets requirements (PHP 8.1+, MySQL 5.7+)
- [ ] Web server configured (Nginx/Apache)
- [ ] SSL certificate installed
- [ ] Domain DNS configured
- [ ] Firewall configured
- [ ] Backup strategy in place

### Application Deployment
- [ ] Files uploaded to server
- [ ] Folder structure properly organized
- [ ] .env file configured with production settings
- [ ] Database created and imported
- [ ] Composer dependencies installed
- [ ] Laravel optimizations applied:
  - [ ] `php artisan config:cache`
  - [ ] `php artisan route:cache`
  - [ ] `php artisan view:cache`
- [ ] Storage link created: `php artisan storage:link`
- [ ] File permissions set correctly
- [ ] Database migrations run: `php artisan migrate --force`

### Web Server Configuration
- [ ] Document root points to /public folder
- [ ] URL rewriting enabled (.htaccess or nginx config)
- [ ] PHP version and extensions verified
- [ ] File upload limits configured
- [ ] Security headers configured
- [ ] Error pages customized (optional)

## Post-Deployment ✅

### Testing
- [ ] Homepage loads correctly
- [ ] Login system works
- [ ] Database connections successful
- [ ] File uploads work
- [ ] Email functionality tested (if applicable)
- [ ] All major features tested
- [ ] Mobile responsiveness checked
- [ ] Cross-browser compatibility verified
- [ ] Performance testing completed

### Security Verification
- [ ] HTTPS working properly
- [ ] Security headers present
- [ ] Sensitive files not accessible
- [ ] Error messages don't reveal sensitive info
- [ ] File upload restrictions working
- [ ] Admin areas properly protected

### Monitoring Setup
- [ ] Error logging configured
- [ ] Access logs enabled
- [ ] Uptime monitoring setup (optional)
- [ ] Performance monitoring (optional)
- [ ] Backup verification
- [ ] Update procedures documented

### Documentation
- [ ] Deployment notes documented
- [ ] Admin credentials securely stored
- [ ] Maintenance procedures documented
- [ ] Contact information for hosting provider saved
- [ ] Regular maintenance schedule planned

## Emergency Procedures ⚠️

### Rollback Plan
- [ ] Previous version backup available
- [ ] Database rollback procedure documented
- [ ] DNS revert procedure known
- [ ] Emergency contact list ready

### Common Issues Solutions
- [ ] 500 Internal Server Error → Check file permissions and .env
- [ ] Database connection error → Verify credentials and host
- [ ] 404 errors → Check URL rewriting configuration
- [ ] File upload fails → Check folder permissions and PHP limits
- [ ] CSS/JS not loading → Check static file serving and paths

## Hosting-Specific Notes

### Shared Hosting (cPanel)
- [ ] PHP version selected in cPanel
- [ ] File Manager used for uploads
- [ ] Database imported via phpMyAdmin
- [ ] Subdomain/domain configuration
- [ ] Email accounts setup (if needed)

### VPS/Dedicated Server
- [ ] Server updates applied
- [ ] Security patches installed
- [ ] Monitoring tools configured
- [ ] Automated backups setup
- [ ] SSH keys configured

### Cloud Hosting (AWS, DigitalOcean, etc.)
- [ ] Instance/droplet properly sized
- [ ] Load balancing configured (if needed)
- [ ] CDN setup (optional)
- [ ] Auto-scaling configured (if needed)
- [ ] Backup snapshots scheduled

## Final Sign-off ✅

- [ ] **Client/Stakeholder approval received**
- [ ] **Go-live announcement sent**
- [ ] **Documentation handed over**
- [ ] **Support procedures activated**
- [ ] **Post-launch monitoring scheduled**

---

**Deployment Date:** ___________  
**Deployed By:** ___________  
**Approved By:** ___________  
**Next Review Date:** ___________
