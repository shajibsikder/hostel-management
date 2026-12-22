# Smart Hostel Management System

A web-based Hostel Management System built with PHP, MySQL, HTML, CSS, and JavaScript. It helps colleges and hostels manage students, rooms, fees, complaints, leave requests, visitors, staff, and notices in one place.

## Key Features

### Admin Panel
- Dashboard with hostel overview and statistics.
- Manage student registrations, approvals, profiles, and records.
- Room management, room allocation, and room member tracking.
- Fee management and payment tracking.
- Manage student complaints, leave requests, and incidents.
- Staff and visitor management.
- Publish, pin, and manage hostel notices.

### Student Panel
- Student dashboard and profile management.
- View assigned room and roommates.
- Submit and track complaints and leave requests.
- View hostel notices and announcements.

## Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP (MySQLi) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, JavaScript |
| Email Service | PHPMailer, SMTP |
| Development Environment | XAMPP / Apache / MySQL |

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/shajibsikder/hostel-management.git
```

### 2. Move the Project

Place the project folder inside your web server's document root (`htdocs` or `public_html`).

### 3. Create the Database

- Open phpMyAdmin and create a new MySQL database.
- Import `database/smart_hostel_management.sql` into the database.

### 4. Configure Database Connection

Open `config/db.php` and update `$host`, `$user`, `$password`, `$database`, and `$port` for your environment.

### 5. Run the Application

Start Apache and MySQL, then open `http://localhost/hostel-management/` in your browser.

## Developer

**Md. Shajib Sikder**  
Full-Stack Web Developer

- **GitHub:** [github.com/shajibsikder](https://github.com/shajibsikder)
- **LinkedIn:** [linkedin.com/in/shajibsikder](https://www.linkedin.com/in/shajibsikder/)
- **Portfolio:** [tech.weekmotion.com](https://tech.weekmotion.com/)
- **Facebook:** [facebook.com/shajibno1](https://www.facebook.com/shajibno1)
- **Email:** shajibsikder11@gmail.com

## License

This project is intended for educational and learning purposes. Please contact the developer before redistributing or using it commercially.
