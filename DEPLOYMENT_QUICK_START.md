# 🚀 Quick AWS EC2 Deployment - Command Reference

## One-Time Setup Commands (Copy & Paste)

### 1. System Update & LAMP Installation
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Apache
sudo apt install apache2 -y
sudo systemctl start apache2
sudo systemctl enable apache2

# Install MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Install PHP 8.1 and extensions
sudo apt install php8.1 libapache2-mod-php8.1 php8.1-mysql php8.1-curl php8.1-gd php8.1-mbstring php8.1-xml php8.1-zip -y
sudo systemctl restart apache2
```

### 2. Setup Database
```bash
# Login to MySQL
sudo mysql -u root -p
```

```sql
-- Run these in MySQL prompt
CREATE DATABASE homelystores;
CREATE USER 'homelystores_user'@'localhost' IDENTIFIED BY 'YourPassword123!';
GRANT ALL PRIVILEGES ON homelystores.* TO 'homelystores_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Deploy Project Files
```bash
# Copy files to web root
sudo rm -rf /var/www/html/*
sudo cp -r /home/ubuntu/HomelyStores/* /var/www/html/

# Set permissions
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/
sudo chmod -R 777 /var/www/html/assets/images/products/

# Import database
mysql -u homelystores_user -p homelystores < /home/ubuntu/HomelyStores/homelystores.sql
```

### 4. Install Composer Dependencies
```bash
cd /var/www/html
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer
sudo -u www-data composer install --no-dev
```

### 5. Configure Apache
```bash
# Enable rewrite module
sudo a2enmod rewrite

# Restart Apache
sudo systemctl restart apache2
```

### 6. Setup SSL (Optional - for domain)
```bash
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

### 7. Enable Firewall
```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Apache Full'
sudo ufw enable
```

---

## Upload Files from Windows

### Using SCP (PowerShell)
```powershell
# From C:\xampp\htdocs folder
scp -i "C:\path\to\key.pem" -r HomelyStores ubuntu@YOUR_EC2_IP:/home/ubuntu/
```

---

## Don't Forget!

1. **Update database credentials** in `/var/www/html/src/Config/Database.php`
2. **Set strong passwords** for MySQL user
3. **Configure Security Group** to allow ports 22, 80, 443
4. **Test website** at `http://YOUR_EC2_PUBLIC_IP`

---

## Quick Troubleshooting

```bash
# Check logs
sudo tail -f /var/log/apache2/error.log

# Restart services
sudo systemctl restart apache2
sudo systemctl restart mysql

# Fix permissions
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 777 /var/www/html/assets/images/products/
```

---

**Full Guide:** See `AWS_DEPLOYMENT_GUIDE.md` for detailed instructions.
