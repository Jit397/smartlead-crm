# SmartLead CRM - Deployment Guide

## Quick Deployment Checklist

- [ ] Database setup complete
- [ ] Backend configuration updated
- [ ] Frontend environment variables set
- [ ] Apache/Nginx configured
- [ ] SSL certificate installed (production)
- [ ] Application tested locally
- [ ] Code pushed to repository
- [ ] Live deployment verified

## Cloud Platform Deployment Options

### Option 1: Deploy Backend on Shared Hosting (cPanel)

1. **Upload Files**
   ```bash
   # Zip the backend folder
   zip -r backend.zip backend/
   
   # Upload via cPanel File Manager or FTP
   ```

2. **Database Setup**
   - Create MySQL database via cPanel
   - Import `schema.sql` using phpMyAdmin
   - Note database name, username, password

3. **Configure Backend**
   - Update `backend/app/config/Database.php` with cPanel database credentials
   - Ensure `.htaccess` is in `public` directory

4. **Set Document Root**
   - Point domain to `backend/public` directory
   - Enable mod_rewrite in Apache

### Option 2: Deploy Backend on VPS (DigitalOcean, AWS, etc.)

1. **Server Setup**
   ```bash
   # Update system
   sudo apt update && sudo apt upgrade -y
   
   # Install Apache, PHP, MySQL
   sudo apt install apache2 php php-mysql php-mbstring php-xml mysql-server -y
   
   # Enable mod_rewrite
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. **Clone Repository**
   ```bash
   cd /var/www/html
   git clone <your-repo-url> smartlead-crm
   cd smartlead-crm
   ```

3. **Configure Apache Virtual Host**
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/smartlead-crm/backend/public
       
       <Directory /var/www/html/smartlead-crm/backend/public>
           Options -Indexes +FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/smartlead-error.log
       CustomLog ${APACHE_LOG_DIR}/smartlead-access.log combined
   </VirtualHost>
   ```
   
   Save to `/etc/apache2/sites-available/smartlead.conf`
   
   ```bash
   sudo a2ensite smartlead.conf
   sudo systemctl reload apache2
   ```

4. **Database Setup**
   ```bash
   sudo mysql
   ```
   ```sql
   CREATE DATABASE smartlead_crm;
   CREATE USER 'smartlead_user'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON smartlead_crm.* TO 'smartlead_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```
   
   Import schema:
   ```bash
   mysql -u smartlead_user -p smartlead_crm < backend/database/schema.sql
   ```

5. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/smartlead-crm
   sudo chmod -R 755 /var/www/html/smartlead-crm
   ```

### Option 3: Deploy Frontend on Netlify

1. **Build the App**
   ```bash
   cd frontend
   npm install
   npm run build
   ```

2. **Deploy to Netlify**
   - Install Netlify CLI: `npm install -g netlify-cli`
   - Login: `netlify login`
   - Deploy: `netlify deploy --prod`
   - Or use Netlify's web interface to drag & drop the `build` folder

3. **Configure Environment**
   - Add environment variable in Netlify dashboard
   - Variable: `REACT_APP_API_URL`
   - Value: `https://yourdomain.com/api`

4. **Enable SPA Routing**
   Create `frontend/public/_redirects`:
   ```
   /*    /index.html   200
   ```

### Option 4: Deploy Frontend on Vercel

1. **Install Vercel CLI**
   ```bash
   npm install -g vercel
   ```

2. **Deploy**
   ```bash
   cd frontend
   vercel --prod
   ```

3. **Configure Environment Variables**
   - Add in Vercel dashboard or via CLI
   - Key: `REACT_APP_API_URL`
   - Value: `https://yourdomain.com/api`

### Option 5: All-in-One VPS Deployment

Deploy both backend and frontend on the same server:

1. **Build Frontend**
   ```bash
   cd frontend
   npm install
   npm run build
   ```

2. **Configure Apache for SPA**
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/smartlead-crm/frontend/build
       
       # API Backend
       ProxyPass /api http://localhost/backend/public/api
       ProxyPassReverse /api http://localhost/backend/public/api
       
       # Frontend SPA
       <Directory /var/www/html/smartlead-crm/frontend/build>
           Options -Indexes +FollowSymLinks
           AllowOverride All
           Require all granted
           
           # SPA Routing
           RewriteEngine On
           RewriteBase /
           RewriteRule ^index\.html$ - [L]
           RewriteCond %{REQUEST_FILENAME} !-f
           RewriteCond %{REQUEST_FILENAME} !-d
           RewriteRule . /index.html [L]
       </Directory>
   </VirtualHost>
   ```

## SSL/HTTPS Setup (Production)

### Using Let's Encrypt (Free)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Obtain certificate
sudo certbot --apache -d yourdomain.com

# Auto-renewal (add to crontab)
0 0 * * * certbot renew --quiet
```

## Environment Variables

### Backend (.env - if needed)
```env
DB_HOST=localhost
DB_NAME=smartlead_crm
DB_USER=smartlead_user
DB_PASS=your_password
JWT_SECRET=your_secret_key
```

### Frontend (.env.production)
```env
REACT_APP_API_URL=https://yourdomain.com/api
```

## Performance Optimization

### Backend
1. Enable PHP OPcache
   ```bash
   sudo apt install php-opcache
   ```
   
2. Configure PHP
   ```ini
   # /etc/php/8.x/apache2/php.ini
   opcache.enable=1
   opcache.memory_consumption=128
   max_execution_time=300
   upload_max_filesize=10M
   post_max_size=10M
   ```

3. Enable Gzip compression in Apache
   ```apache
   <IfModule mod_deflate.c>
     AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
   </IfModule>
   ```

### Frontend
1. Build optimization is handled by React build process
2. Enable browser caching via `.htaccess`
3. Use CDN for static assets (optional)

## Monitoring & Logging

### Backend Logs
```bash
# Apache error logs
tail -f /var/log/apache2/error.log

# Apache access logs
tail -f /var/log/apache2/access.log
```

### Database Logs
```bash
# MySQL slow query log
tail -f /var/log/mysql/slow-query.log
```

## Backup Strategy

### Database Backup
```bash
# Create backup script: /home/backup-db.sh
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u smartlead_user -p smartlead_crm > /backups/smartlead_$DATE.sql
find /backups -name "smartlead_*.sql" -mtime +7 -delete

# Add to crontab
0 2 * * * /home/backup-db.sh
```

### File Backup
```bash
# Backup application files
tar -czf /backups/smartlead_files_$(date +%Y%m%d).tar.gz /var/www/html/smartlead-crm
```

## Security Checklist

- [ ] Change default database passwords
- [ ] Update JWT secret key
- [ ] Enable HTTPS/SSL
- [ ] Configure firewall (UFW)
- [ ] Disable directory listing
- [ ] Set proper file permissions (755 for directories, 644 for files)
- [ ] Keep PHP and MySQL updated
- [ ] Enable fail2ban for brute force protection
- [ ] Configure CORS properly
- [ ] Sanitize all user inputs
- [ ] Use prepared statements (already implemented)

## Troubleshooting

### Common Issues

1. **500 Internal Server Error**
   - Check Apache error logs
   - Verify `.htaccess` is correct
   - Ensure mod_rewrite is enabled

2. **Database Connection Failed**
   - Verify credentials in `Database.php`
   - Check MySQL service is running
   - Confirm database exists

3. **CORS Errors**
   - Verify CORS middleware is loaded
   - Check allowed origins
   - Ensure preflight requests are handled

4. **Frontend Can't Connect to API**
   - Verify `REACT_APP_API_URL` is correct
   - Check API endpoint is accessible
   - Inspect browser console for errors

## Post-Deployment Testing

1. **Test Registration**
   - Create new account
   - Verify email validation
   - Check password hashing

2. **Test Authentication**
   - Login with credentials
   - Verify JWT token generation
   - Test protected routes

3. **Test CRUD Operations**
   - Create lead
   - Read/view leads
   - Update lead
   - Delete lead

4. **Test Filtering**
   - Filter by status
   - Search leads
   - Test pagination

5. **Test Analytics**
   - View analytics dashboard
   - Verify charts display correctly

## Maintenance

### Regular Tasks
- Weekly: Review error logs
- Monthly: Check disk space
- Monthly: Update dependencies
- Quarterly: Review security patches
- Quarterly: Optimize database

### Updates
```bash
# Backend
git pull origin main

# Frontend
cd frontend
npm install
npm run build
```

## Support & Documentation

- GitHub Repository: <your-repo-url>
- Documentation: README.md
- API Docs: See README.md
- Issues: GitHub Issues page

---

For additional help, refer to the main README.md or create an issue on GitHub.
