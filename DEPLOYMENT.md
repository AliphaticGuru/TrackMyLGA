# TrackMyLGA - Deployment Guide

## Pre-Deployment Checklist

### Security
- [ ] Set `APP_DEBUG = false` in `config/config.php`
- [ ] Update database credentials in `docker-compose.yml`
- [ ] Use strong passwords for MySQL
- [ ] Enable HTTPS (set `COOKIE_SECURE = true`)
- [ ] Configure firewall rules
- [ ] Set up SSL/TLS certificates

### Performance
- [ ] Configure database indexes (included in schema)
- [ ] Set up caching headers for static assets
- [ ] Enable gzip compression in Apache
- [ ] Consider CDN for uploads directory

### Monitoring
- [ ] Set up error logging to file
- [ ] Configure log rotation
- [ ] Set up uptime monitoring
- [ ] Configure database backups (daily)

## Docker Deployment

### Option 1: Docker Hub Registry
```bash
# Build image
docker build -t yourusername/trackmylga:1.0.0 .

# Push to registry
docker push yourusername/trackmylga:1.0.0

# Deploy
docker pull yourusername/trackmylga:1.0.0
docker-compose up -d
```

### Option 2: Production Docker Compose
```yaml
# Update docker-compose.yml for production
version: '3.8'

services:
  php-app:
    image: trackmylga:1.0.0
    restart: always
    environment:
      - APP_DEBUG=false
      - DB_HOST=db.example.com
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./uploads:/var/www/html/uploads
      - ./ssl:/etc/apache2/ssl
```

## Traditional Server Deployment

### Requirements
- PHP 8.1+
- MySQL 8.0+
- Apache 2.4+ with mod_rewrite
- PHP extensions: gd, pdo, pdo_mysql

### Installation Steps
```bash
# 1. Clone repository
git clone <repo-url> /var/www/trackmylga

# 2. Set permissions
chown -R www-data:www-data /var/www/trackmylga
chmod -R 755 /var/www/trackmylga/uploads
chmod -R 755 /var/www/trackmylga/sessions

# 3. Create MySQL database
mysql -u root -p < database/schema.sql

# 4. Configure Apache VirtualHost
<VirtualHost *:80>
    ServerName trackmylga.example.com
    DocumentRoot /var/www/trackmylga/public
    
    <Directory /var/www/trackmylga/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

# 5. Enable rewrite module
a2enmod rewrite
systemctl restart apache2
```

## Environment Configuration

Create `.env` file (not in version control):
```env
# Database
DB_TYPE=mysql
DB_HOST=localhost
DB_NAME=trackmylga
DB_USER=trackuser
DB_PASS=secure_password_here
DB_PORT=3306

# Application
APP_DEBUG=false
APP_ENV=production

# Session
SESSION_LIFETIME=604800

# Upload
MAX_UPLOAD_SIZE=5242880

# Mail (for notifications)
MAIL_HOST=smtp.example.com
MAIL_USER=noreply@example.com
MAIL_PASS=email_password
```

Load environment variables in `config/config.php`:
```php
require_once '.env';
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
// ... etc
```

## Database Migration

### From SQLite to MySQL
```bash
# Export SQLite data
sqlite3 trackmylga.sqlite .dump > backup.sql

# Import to MySQL (adjust format as needed)
mysql -u trackuser -p trackmylga < database/schema.sql
```

### Backup Strategy
```bash
# Daily backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u trackuser -p trackmylga > \
  /backups/trackmylga_$DATE.sql

# Retain backups for 30 days
find /backups -name "trackmylga_*.sql" -mtime +30 -delete
```

## Monitoring & Logging

### Error Logging
Update `config/config.php`:
```php
ini_set('error_log', '/var/log/trackmylga/error.log');
ini_set('log_errors', 1);
```

### Access Logging (Apache)
```apache
CustomLog /var/log/trackmylga/access.log combined
ErrorLog /var/log/trackmylga/error.log
```

### Application Health Check
```bash
# Add to cron (every 5 minutes)
*/5 * * * * curl -f http://localhost/api/lgas || \
  mail -s "TrackMyLGA health check failed" admin@example.com
```

## SSL/HTTPS Setup

### Using Let's Encrypt with Certbot
```bash
# Install certbot
apt-get install certbot python3-certbot-apache

# Generate certificate
certbot certonly --apache -d trackmylga.example.com

# Update Apache config
SSLEngine on
SSLCertificateFile /etc/letsencrypt/live/trackmylga.example.com/fullchain.pem
SSLCertificateKeyFile /etc/letsencrypt/live/trackmylga.example.com/privkey.pem

# Redirect HTTP to HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Update config/config.php
define('COOKIE_SECURE', true);
```

## Performance Tuning

### Apache Configuration
```apache
# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/css text/javascript application/json
</IfModule>

# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpeg "access plus 30 days"
    ExpiresByType image/png "access plus 30 days"
    ExpiresByType text/css "access plus 7 days"
    ExpiresByType text/javascript "access plus 7 days"
</IfModule>

# Disable directory listing
<Directory /var/www/trackmylga>
    Options -Indexes
</Directory>
```

### Database Optimization
```sql
-- Add indexes for common queries
ALTER TABLE projects ADD INDEX idx_status (status);
ALTER TABLE projects ADD INDEX idx_created_at (created_at);

-- Analyze tables
ANALYZE TABLE lgas;
ANALYZE TABLE projects;
ANALYZE TABLE project_photos;
```

## Scaling Considerations

### High Traffic Setup
1. **Load Balancer** (HAProxy/nginx)
2. **Multiple PHP servers** (behind load balancer)
3. **Separate Database Server** (managed MySQL)
4. **CDN for assets** (Cloudflare/AWS CloudFront)
5. **File storage** (S3/Object storage)
6. **Caching layer** (Redis/Memcached)

### Database Scaling
```bash
# Read replica for reporting
# Configure master-slave replication

# Archive old photos
mysql> DELETE FROM project_photos 
       WHERE submission_date < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

## Rollback Plan

### If deployment fails
```bash
# Stop current version
docker-compose down

# Restore from backup
mysql -u trackuser -p trackmylga < /backups/latest.sql

# Start previous version
git checkout <previous-tag>
docker-compose up -d

# Verify
curl http://localhost/api/lgas
```

## Post-Deployment

### Verification Checklist
- [ ] Application loads at domain
- [ ] Database connections working
- [ ] Image uploads working
- [ ] HTTPS/SSL working
- [ ] API endpoints responding
- [ ] Logs being written correctly
- [ ] Backups running on schedule

### Performance Testing
```bash
# Load test with Apache Bench
ab -n 1000 -c 10 http://trackmylga.example.com/

# Monitor with tools
htop
iotop
mysql > SHOW PROCESSLIST;
```

## Rollback Scenarios

| Issue | Solution |
|-------|----------|
| Database connection fails | Check credentials, verify MySQL running |
| Images not uploading | Check permissions on uploads directory |
| High CPU usage | Check for slow queries, optimize indexes |
| Memory issues | Increase server RAM or enable swap |
| Disk space | Archive old photos, increase storage |

## Support & Maintenance

### Regular Tasks
- Daily: Monitor error logs
- Weekly: Review database size
- Monthly: Run backups verification
- Quarterly: Security updates
- Annually: Capacity planning

### Emergency Contacts
- System Admin: [contact info]
- Database Admin: [contact info]
- Security Team: [contact info]

---

**Last Updated**: June 2024
**Version**: 1.0.0
**Status**: Production Ready
