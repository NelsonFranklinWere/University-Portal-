# Setup Instructions for International College Website

## 🚀 Quick Setup Guide

### Option 1: Using XAMPP (Recommended for Windows)

1. **Download and Install XAMPP**
   - Go to https://www.apachefriends.org/
   - Download XAMPP for Windows
   - Install with default settings

2. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services
   - Both should show green status

3. **Place Project Files**
   - Copy all project files to: `C:\xampp\htdocs\colle\`
   - Or create a folder in htdocs and copy files there

4. **Set Up Database**
   - Open browser and go to: `http://localhost/phpmyadmin`
   - Create new database: `international_college`
   - Import the `backend/database.sql` file

5. **Configure Database Connection**
   - Edit `backend/config.php`
   - Update credentials if needed (default should work with XAMPP)

6. **Access the Website**
   - Go to: `http://localhost/colle/`
   - Student Portal: `http://localhost/colle/login.html`

### Option 2: Using WAMP (Windows)

1. **Download and Install WAMP**
   - Go to https://www.wampserver.com/
   - Download and install WAMP
   - Start WAMP services

2. **Follow steps 3-6 from XAMPP option**

### Option 3: Using MAMP (Mac/Windows)

1. **Download and Install MAMP**
   - Go to https://www.mamp.info/
   - Download and install MAMP
   - Start MAMP services

2. **Follow steps 3-6 from XAMPP option**

## 🔧 Manual PHP Setup

### Windows

1. **Download PHP**
   - Go to https://windows.php.net/download/
   - Download PHP 8.x Thread Safe version
   - Extract to `C:\php\`

2. **Configure PHP**
   - Copy `php.ini-development` to `php.ini`
   - Edit `php.ini` and uncomment:
     ```ini
     extension=pdo_mysql
     extension=mysqli
     extension=openssl
     ```

3. **Add PHP to PATH**
   - Add `C:\php\` to system PATH
   - Restart command prompt

4. **Install MySQL**
   - Download MySQL Community Server
   - Install with default settings
   - Remember root password

### Mac

1. **Install Homebrew** (if not installed)
   ```bash
   /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
   ```

2. **Install PHP and MySQL**
   ```bash
   brew install php mysql
   ```

3. **Start MySQL**
   ```bash
   brew services start mysql
   ```

### Linux (Ubuntu/Debian)

1. **Install LAMP Stack**
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql php-curl php-json
   ```

2. **Start Services**
   ```bash
   sudo systemctl start apache2
   sudo systemctl start mysql
   ```

## 📊 Database Setup

### Using phpMyAdmin

1. **Access phpMyAdmin**
   - Go to `http://localhost/phpmyadmin`
   - Login with root credentials

2. **Create Database**
   - Click "New" on left sidebar
   - Enter database name: `international_college`
   - Click "Create"

3. **Import Schema**
   - Select the `international_college` database
   - Click "Import" tab
   - Choose file: `backend/database.sql`
   - Click "Go"

### Using Command Line

1. **Access MySQL**
   ```bash
   mysql -u root -p
   ```

2. **Create and Import**
   ```sql
   CREATE DATABASE international_college;
   USE international_college;
   SOURCE backend/database.sql;
   ```

## 🔐 Default Login Credentials

After setup, you can login with:

- **Student ID:** `STU2024001`
- **Password:** `password123`
- **Name:** Nelson Kimethu

## 🧪 Testing the Setup

1. **Test PHP**
   - Create `test.php` with: `<?php phpinfo(); ?>`
   - Access via browser: `http://localhost/test.php`

2. **Test Database**
   - Run: `php backend/setup.php`
   - Should show success messages

3. **Test Website**
   - Go to: `http://localhost/colle/`
   - Click "Student Portal"
   - Try logging in with demo credentials

## 🐛 Troubleshooting

### Common Issues

1. **PHP Not Found**
   - Check if PHP is in PATH
   - Restart command prompt after adding to PATH
   - Use full path: `C:\php\php.exe`

2. **Database Connection Error**
   - Check MySQL is running
   - Verify database exists
   - Check credentials in `backend/config.php`

3. **Permission Errors**
   - Ensure web server has read access to files
   - Check file permissions on uploads folder

4. **Port Conflicts**
   - Change Apache port if 80 is busy
   - Change MySQL port if 3306 is busy

### Error Logs

- **Apache:** `C:\xampp\apache\logs\error.log`
- **PHP:** Check `php.ini` error_log setting
- **MySQL:** `C:\xampp\mysql\data\mysql_error.log`

## 📁 File Structure After Setup

```
C:\xampp\htdocs\colle\
├── index.html
├── login.html
├── portal.html
├── backend/
│   ├── config.php
│   ├── login.php
│   ├── database.sql
│   └── ...
├── style.css
├── portal.css
└── ...
```

## 🚀 Production Deployment

For production deployment:

1. **Security**
   - Change default passwords
   - Update JWT secret in config
   - Enable HTTPS
   - Set proper file permissions

2. **Performance**
   - Enable PHP OPcache
   - Configure MySQL for production
   - Set up caching

3. **Backup**
   - Regular database backups
   - File system backups
   - Version control

## 📞 Support

If you encounter issues:

1. Check error logs
2. Verify all services are running
3. Test with simple PHP file first
4. Check file permissions
5. Verify database connection

---

**Note:** This setup guide assumes basic familiarity with web development. If you're new to PHP/MySQL, consider using XAMPP for the easiest setup experience. 