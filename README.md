# International College Website & Student Portal

A comprehensive college website with a full-featured student portal, built with HTML, CSS, JavaScript, and PHP with MySQL backend.

## 🌟 Features

### Public Website
- **Homepage** with hero section, featured programs, and testimonials
- **Schools Pages** - Informatics, Health Sciences, Business, Engineering, Education
- **Courses & Fees** with filtering and search functionality
- **Admissions** with online application form
- **News & Events** with latest updates
- **Contact** page with contact form
- **About** page with college information

### Student Portal
- **Login System** with secure authentication
- **Dashboard** with overview and quick stats
- **Profile Management** with personal and academic information
- **Course Management** - view enrolled courses and progress
- **Course Registration** - register for new courses
- **Grades & Results** - view academic performance and GPA
- **Fee Management** - view statements and make payments
- **Payment System** - multiple payment methods
- **Timetable** - class schedules and events
- **Library** - book management and digital resources
- **Secure Logout** with session management

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server
- Modern web browser

### Installation

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd international-college
   ```

2. **Set up the database**
   ```bash
   # Make sure MySQL is running
   php backend/setup.php
   ```

3. **Configure database connection**
   - Edit `backend/config.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'international_college');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

4. **Start the web server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000
   
   # Or using Python (if available)
   python -m http.server 8000
   ```

5. **Access the website**
   - Open your browser and go to: `http://localhost:8000`
   - For student portal login: `http://localhost:8000/login.html`

## 📊 Database Schema

The application uses a comprehensive MySQL database with the following main tables:

- **students** - Student information and profiles
- **student_passwords** - Secure password storage
- **courses** - Course catalog and details
- **instructors** - Faculty information
- **course_enrollments** - Student course registrations
- **grades** - Academic performance records
- **fees** - Financial records and statements
- **payments** - Payment transactions
- **library_books** - Library catalog
- **book_borrowings** - Book lending records
- **activity_logs** - User activity tracking
- **login_attempts** - Security and authentication logs

## 🔐 Security Features

- **Password Hashing** - Secure password storage using bcrypt
- **Session Management** - Secure session handling with regeneration
- **CSRF Protection** - Cross-site request forgery prevention
- **Brute Force Protection** - Login attempt limiting
- **Input Sanitization** - Protection against SQL injection and XSS
- **HTTPS Ready** - Secure cookie and session configuration

## 👤 Demo Accounts

### Student Login
- **Student ID:** `STU2024001`
- **Password:** `password123`
- **Name:** Nelson Kimethu
- **Program:** Diploma in Computer Science

## 🎨 Customization

### Styling
- Main website styles: `style.css`
- Portal styles: `portal.css`
- Responsive design for all devices

### Content
- Update college information in HTML files
- Modify course data in the database
- Add new schools and programs

### Configuration
- Database settings: `backend/config.php`
- Site settings: Update constants in config file
- Email settings: Configure SMTP for notifications

## 📁 File Structure

```
international-college/
├── index.html              # Homepage
├── about.html              # About page
├── courses.html            # Courses listing
├── admissions.html         # Admissions form
├── news.html              # News & events
├── contact.html           # Contact page
├── schools.html           # Schools overview
├── schools/               # Individual school pages
│   ├── informatics.html
│   ├── health.html
│   ├── business.html
│   ├── engineering.html
│   └── education.html
├── login.html             # Student portal login
├── portal.html            # Portal dashboard
├── profile.html           # Student profile
├── courses.html           # My courses
├── registration.html      # Course registration
├── grades.html            # Grades & results
├── fees.html              # Fee statement
├── payment.html           # Payment page
├── timetable.html         # Class timetable
├── library.html           # Library resources
├── logout.html            # Logout page
├── style.css              # Main website styles
├── portal.css             # Portal styles
├── portal.js              # Portal JavaScript
├── backend/               # PHP backend
│   ├── config.php         # Database configuration
│   ├── login.php          # Authentication handler
│   ├── logout.php         # Logout handler
│   ├── api.php            # General API endpoints
│   ├── setup.php          # Database setup script
│   └── database.sql       # Database schema
├── images/                # Image assets
└── README.md              # This file
```

## 🔧 API Endpoints

The backend provides RESTful API endpoints:

- `POST /backend/login.php` - User authentication
- `POST /backend/logout.php` - User logout
- `GET /backend/api.php?endpoint=profile` - Get user profile
- `PUT /backend/api.php?endpoint=profile` - Update profile
- `GET /backend/api.php?endpoint=courses` - Get enrolled courses
- `GET /backend/api.php?endpoint=grades` - Get academic grades
- `GET /backend/api.php?endpoint=fees` - Get fee information
- `GET /backend/api.php?endpoint=timetable` - Get class schedule
- `GET /backend/api.php?endpoint=library` - Get library data
- `GET /backend/api.php?endpoint=notifications` - Get notifications

## 🚀 Deployment

### Local Development
1. Use PHP built-in server for development
2. Ensure MySQL is running
3. Run setup script to initialize database

### Production Deployment
1. **Web Server Setup**
   - Configure Apache/Nginx
   - Set up SSL certificate
   - Configure virtual host

2. **Database Setup**
   - Create production MySQL database
   - Update database credentials in config
   - Import database schema

3. **Security Configuration**
   - Update JWT secret in config
   - Configure proper file permissions
   - Set up firewall rules

4. **Email Configuration**
   - Configure SMTP settings
   - Set up email templates
   - Test email functionality

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check MySQL is running
   - Verify database credentials
   - Ensure database exists

2. **Login Not Working**
   - Check database setup
   - Verify sample user exists
   - Check PHP error logs

3. **Styling Issues**
   - Clear browser cache
   - Check CSS file paths
   - Verify file permissions

4. **API Errors**
   - Check PHP error logs
   - Verify endpoint URLs
   - Check database connectivity

### Error Logs
- PHP errors: Check web server error logs
- Database errors: Check MySQL error logs
- Browser errors: Check browser developer console

## 📝 License

This project is created for educational purposes. Feel free to modify and use for your own projects.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

For support or questions:
- Check the troubleshooting section
- Review the code comments
- Create an issue in the repository

---

**International College** - Excellence in Education Since 1995 