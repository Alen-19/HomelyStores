# 🚀 AWS EC2 Deployment Guide for HomelyStores

## Complete Step-by-Step Guide to Deploy PHP Website with MySQL on AWS EC2

---

## 📋 Prerequisites

- AWS Account
- Your project files ready
- Basic command line knowledge
- SSH client (PuTTY for Windows or built-in SSH)

---

## 🎯 STEP 1: Create and Configure EC2 Instance

### 1.1 Launch EC2 Instance

1. **Login to AWS Console**
   - Go to https://aws.amazon.com/console/
   - Navigate to EC2 Dashboard

2. **Launch Instance**
   - Click "Launch Instance"
   - Choose a name: `homelystores-server`

3. **Select AMI (Amazon Machine Image)**
   - Choose: **Ubuntu Server 22.04 LTS** (Free tier eligible)
   - Architecture: 64-bit (x86)

4. **Choose Instance Type**
   - Select: **t2.micro** (Free tier: 1 vCPU, 1 GB RAM)
   - Or **t2.small** for better performance (2 GB RAM)

5. **Create Key Pair** (Important!)
   - Click "Create new key pair"
   - Name: `homelystores-key`
   - Type: RSA
   - Format: `.pem` (for Linux/Mac) or `.ppk` (for Windows/PuTTY)
   - **Download and save securely** - you can't download it again!

6. **Network Settings**
   - Create security group: `homelystores-sg`
   - Allow SSH: Port 22 (Your IP only - for security)
   - Allow HTTP: Port 80 (0.0.0.0/0 - public access)
   - Allow HTTPS: Port 443 (0.0.0.0/0 - public access)
   - Allow MySQL: Port 3306 (Your IP only - optional, for remote management)

7. **Storage**
   - 8 GB (Free tier) or 20 GB for production
   - gp3 (General Purpose SSD)

8. **Launch Instance**
   - Click "Launch Instance"
   - Wait 2-3 minutes for instance to start

---

## 🔐 STEP 2: Connect to EC2 Instance

### Option A: Windows (PowerShell/Command Prompt)

```powershell
# Navigate to where you saved the .pem file
cd C:\Users\YourName\Downloads

# Set correct permissions (PowerShell)
icacls "homelystores-key.pem" /inheritance:r
icacls "homelystores-key.pem" /grant:r "%username%:R"

# Connect to EC2
ssh -i "homelystores-key.pem" ubuntu@YOUR_EC2_PUBLIC_IP
```

### Option B: Windows (PuTTY)

1. Convert .pem to .ppk using PuTTYgen
2. Open PuTTY
3. Host: `ubuntu@YOUR_EC2_PUBLIC_IP`
4. Connection > SSH > Auth > Browse to .ppk file
5. Click Open

**Replace `YOUR_EC2_PUBLIC_IP` with your actual EC2 public IP from AWS Console**

---

## 🛠️ STEP 3: Install LAMP Stack (Linux, Apache, MySQL, PHP)

### 3.1 Update System

```bash
sudo apt update && sudo apt upgrade -y
```

### 3.2 Install Apache Web Server

```bash
# Install Apache
sudo apt install apache2 -y

# Start and enable Apache
sudo systemctl start apache2
sudo systemctl enable apache2

# Check status
sudo systemctl status apache2

# Test: Visit http://YOUR_EC2_PUBLIC_IP in browser (should see Apache default page)
```

### 3.3 Install MySQL Server

```bash
# Install MySQL
sudo apt install mysql-server -y

# Secure MySQL installation
sudo mysql_secure_installation

# Answer prompts:
# - Set root password: YES (create strong password)
# - Remove anonymous users: YES
# - Disallow root login remotely: YES
# - Remove test database: YES
# - Reload privilege tables: YES

# Start MySQL
sudo systemctl start mysql
sudo systemctl enable mysql
```

### 3.4 Install PHP 8.1

```bash
# Install PHP and required extensions
sudo apt install php8.1 libapache2-mod-php8.1 php8.1-mysql php8.1-curl php8.1-gd php8.1-mbstring php8.1-xml php8.1-zip -y

# Verify PHP installation
php -v

# Restart Apache
sudo systemctl restart apache2
```

### 3.5 Test PHP

```bash
# Create test PHP file
echo "<?php phpinfo(); ?>" | sudo tee /var/www/html/info.php

# Visit: http://YOUR_EC2_PUBLIC_IP/info.php
# You should see PHP info page

# Delete test file (security)
sudo rm /var/www/html/info.php
```

---

## 📦 STEP 4: Upload Your Project Files

### Option A: Using SCP (From Windows)

```powershell
# Navigate to your project folder
cd C:\xampp\htdocs

# Upload entire project (from your local Windows machine)
scp -i "C:\path\to\homelystores-key.pem" -r HomelyStores ubuntu@YOUR_EC2_PUBLIC_IP:/home/ubuntu/
```

### Option B: Using FileZilla (GUI)

1. Install FileZilla
2. Edit > Settings > SFTP > Add key file (.pem or .ppk)
3. Connect:
   - Host: `sftp://YOUR_EC2_PUBLIC_IP`
   - Username: `ubuntu`
   - Port: `22`
4. Drag and drop `HomelyStores` folder to `/home/ubuntu/`

### Option C: Using Git (Recommended for updates)

```bash
# On EC2 instance
cd /home/ubuntu
git clone https://github.com/yourusername/HomelyStores.git
# OR upload via SCP first, then use git for updates
```

---

## 🗄️ STEP 5: Setup MySQL Database

### 5.1 Create Database and User

```bash
# Login to MySQL as root
sudo mysql -u root -p

# In MySQL prompt, run these commands:
```

```sql
-- Create database
CREATE DATABASE homelystores;

-- Create user (replace 'your_password' with strong password)
CREATE USER 'homelystores_user'@'localhost' IDENTIFIED BY 'YourStrongPassword123!';

-- Grant privileges
GRANT ALL PRIVILEGES ON homelystores.* TO 'homelystores_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Exit MySQL
EXIT;
```

### 5.2 Import Database

```bash
# Copy your SQL file to server (if not already uploaded)
# Then import it:
mysql -u homelystores_user -p homelystores < /home/ubuntu/HomelyStores/homelystores.sql

# Enter the password you created above
```

### 5.3 Verify Database

```bash
# Login to check
mysql -u homelystores_user -p homelystores

# In MySQL:
SHOW TABLES;
SELECT * FROM users;
EXIT;
```

---

## ⚙️ STEP 6: Configure Apache for Your Project

### 6.1 Move Project to Web Root

```bash
# Remove default Apache files
sudo rm -rf /var/www/html/*

# Copy your project
sudo cp -r /home/ubuntu/HomelyStores/* /var/www/html/

# Set correct permissions
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/
sudo chmod -R 777 /var/www/html/assets/images/products/
```

### 6.2 Update Database Configuration

```bash
# Edit config file
sudo nano /var/www/html/includes/config.php
```

Update with your database credentials:

```php
<?php
require_once __DIR__ . '/../src/Config/Database.php';

use HomelyStores\Config\Database;

// Database configuration is in src/Config/Database.php
// Update it there

$conn = Database::getInstance()->getConnection();
?>
```

Then edit the Database class:

```bash
sudo nano /var/www/html/src/Config/Database.php
```

Update credentials:

```php
private $host = 'localhost';
private $db_name = 'homelystores';
private $username = 'homelystores_user';
private $password = 'YourStrongPassword123!';  // Use the password you set
```

**Save and exit:** Press `Ctrl+X`, then `Y`, then `Enter`

### 6.3 Configure Apache Virtual Host

```bash
# Create virtual host config
sudo nano /etc/apache2/sites-available/homelystores.conf
```

Add this configuration:

```apache
<VirtualHost *:80>
    ServerAdmin admin@homelystores.com
    ServerName YOUR_DOMAIN.com
    ServerAlias www.YOUR_DOMAIN.com
    DocumentRoot /var/www/html

    <Directory /var/www/html>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

**Save and exit**

```bash
# Enable the site
sudo a2ensite homelystores.conf

# Enable Apache rewrite module
sudo a2enmod rewrite

# Disable default site
sudo a2dissite 000-default.conf

# Test configuration
sudo apache2ctl configtest

# Restart Apache
sudo systemctl restart apache2
```

---

## 🔧 STEP 7: Install Composer and Dependencies

```bash
# Install Composer
cd /var/www/html
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer

# Verify Composer
composer --version

# Install project dependencies
sudo -u www-data composer install --no-dev

# If you get memory errors:
sudo COMPOSER_MEMORY_LIMIT=-1 -u www-data composer install --no-dev
```

---

## 📝 STEP 8: Configure PHP for Production

```bash
# Edit PHP configuration
sudo nano /etc/php/8.1/apache2/php.ini
```

Update these values:

```ini
upload_max_filesize = 20M
post_max_size = 25M
memory_limit = 256M
max_execution_time = 300
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log
```

**Save and exit**

```bash
# Create log directory
sudo mkdir -p /var/log/php
sudo chown www-data:www-data /var/log/php

# Restart Apache
sudo systemctl restart apache2
```

---

## 🌐 STEP 9: Test Your Website

### 9.1 Access via IP

Visit: `http://YOUR_EC2_PUBLIC_IP`

You should see your HomelyStores homepage!

### 9.2 Test Features

- ✅ Register new user
- ✅ Login
- ✅ Browse products
- ✅ Complete profile
- ✅ Place order
- ✅ Admin panel: `http://YOUR_EC2_PUBLIC_IP/admin/dashboard.php`

---

## 🔒 STEP 10: Setup Domain Name (Optional)

### 10.1 Point Domain to EC2

1. Buy domain from Namecheap, GoDaddy, or AWS Route 53
2. Add A Record:
   - Type: A
   - Host: @
   - Value: YOUR_EC2_PUBLIC_IP
   - TTL: 3600

3. Add CNAME Record for www:
   - Type: CNAME
   - Host: www
   - Value: YOUR_DOMAIN.com
   - TTL: 3600

### 10.2 Wait for DNS Propagation (15 mins - 24 hours)

Check: `nslookup YOUR_DOMAIN.com`

---

## 🔐 STEP 11: Setup SSL Certificate (HTTPS) - FREE with Let's Encrypt

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get SSL certificate (replace with your domain)
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Follow prompts:
# - Enter email
# - Agree to terms
# - Choose: Redirect HTTP to HTTPS (option 2)

# Test auto-renewal
sudo certbot renew --dry-run

# Certificate will auto-renew every 90 days
```

Your site is now accessible via: `https://yourdomain.com` 🎉

---

## 📊 STEP 12: Setup Monitoring and Maintenance

### 12.1 Enable Firewall

```bash
# Enable UFW firewall
sudo ufw allow OpenSSH
sudo ufw allow 'Apache Full'
sudo ufw enable

# Check status
sudo ufw status
```

### 12.2 Setup Automatic Backups

```bash
# Create backup script
sudo nano /home/ubuntu/backup.sh
```

Add this content:

```bash
#!/bin/bash
# Backup script for HomelyStores

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/home/ubuntu/backups"
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u homelystores_user -p'YourStrongPassword123!' homelystores > $BACKUP_DIR/db_backup_$DATE.sql

# Backup uploaded images
tar -czf $BACKUP_DIR/images_backup_$DATE.tar.gz /var/www/html/assets/images/products/

# Keep only last 7 days of backups
find $BACKUP_DIR -type f -mtime +7 -delete

echo "Backup completed: $DATE"
```

**Save and exit**

```bash
# Make executable
chmod +x /home/ubuntu/backup.sh

# Test backup
/home/ubuntu/backup.sh

# Schedule daily backups (2 AM)
sudo crontab -e

# Add this line:
0 2 * * * /home/ubuntu/backup.sh >> /var/log/backup.log 2>&1
```

### 12.3 Monitor Logs

```bash
# Apache error logs
sudo tail -f /var/log/apache2/error.log

# PHP error logs
sudo tail -f /var/log/php/error.log

# MySQL logs
sudo tail -f /var/log/mysql/error.log
```

---

## 💰 Cost Estimation

### Free Tier (First 12 months)
- **EC2 t2.micro:** FREE (750 hours/month)
- **Storage:** 30 GB FREE
- **Data Transfer:** 15 GB FREE/month
- **Total:** $0/month

### After Free Tier
- **EC2 t2.micro:** ~$8-10/month
- **EC2 t2.small:** ~$17-20/month
- **Storage (20 GB):** ~$2/month
- **Data Transfer:** ~$0.09/GB
- **Total:** ~$10-25/month

---

## 🚨 Troubleshooting

### Website not loading?
```bash
# Check Apache status
sudo systemctl status apache2

# Check Apache error logs
sudo tail -50 /var/log/apache2/error.log

# Restart Apache
sudo systemctl restart apache2
```

### Database connection error?
```bash
# Check MySQL status
sudo systemctl status mysql

# Test connection
mysql -u homelystores_user -p homelystores

# Check credentials in config file
sudo nano /var/www/html/src/Config/Database.php
```

### Permission errors?
```bash
# Reset permissions
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/
sudo chmod -R 777 /var/www/html/assets/images/products/
```

### Can't upload images?
```bash
# Check folder permissions
ls -la /var/www/html/assets/images/

# Create products folder if missing
sudo mkdir -p /var/www/html/assets/images/products
sudo chown -R www-data:www-data /var/www/html/assets/images/products
sudo chmod -R 777 /var/www/html/assets/images/products
```

---

## 📚 Useful Commands

```bash
# Restart services
sudo systemctl restart apache2
sudo systemctl restart mysql

# Check service status
sudo systemctl status apache2
sudo systemctl status mysql

# View real-time logs
sudo tail -f /var/log/apache2/error.log
sudo tail -f /var/log/php/error.log

# Check disk space
df -h

# Check memory usage
free -h

# Check running processes
top
htop

# Reboot server
sudo reboot
```

---

## ✅ Final Checklist

- [ ] EC2 instance running
- [ ] Apache, MySQL, PHP installed
- [ ] Project files uploaded
- [ ] Database created and imported
- [ ] File permissions set correctly
- [ ] Apache configured
- [ ] Composer dependencies installed
- [ ] Website accessible via IP
- [ ] Admin panel working
- [ ] All features tested
- [ ] Domain configured (optional)
- [ ] SSL certificate installed (optional)
- [ ] Firewall enabled
- [ ] Backups scheduled

---

## 🎉 Congratulations!

Your HomelyStores website is now live on AWS EC2! 

**Access your website:**
- Public: `http://YOUR_EC2_PUBLIC_IP` or `https://yourdomain.com`
- Admin: `http://YOUR_EC2_PUBLIC_IP/admin/dashboard.php`

---

## 📧 Need Help?

If you encounter issues:
1. Check logs: `/var/log/apache2/error.log`
2. Verify permissions: `ls -la /var/www/html`
3. Test database: `mysql -u homelystores_user -p`
4. Restart services: `sudo systemctl restart apache2 mysql`

---

**Created:** October 2025  
**Last Updated:** October 2025  
**Version:** 1.0
