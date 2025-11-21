# Isaac Arch International School - Offline Portal

## Overview
This is a simple offline school portal built with HTML (inline CSS), PHP, and MySQL.
It is designed to run locally using XAMPP.

## Requirements
- Windows or Mac with XAMPP installed
- Browser (Chrome, Edge, Firefox)

## Installation Steps
1. Install XAMPP from https://www.apachefriends.org and run XAMPP Control Panel.
2. Start **Apache** and **MySQL** in XAMPP. Both should turn green.
3. Copy the project folder `isaac_arch` to:
   `C:/xampp/htdocs/isaac_arch/`
4. Open your browser and go to:
   `http://localhost/phpmyadmin`
5. Import the database:
   - Click New then create database name `isaac_arch_school` or import the provided `isaac_arch.sql`.
   - To import click the `Import` tab, choose `isaac_arch.sql` and click Go.
   - This will create tables and an admin user.

## How to Open the Site
- Frontend (visitor): `http://localhost/isaac_arch/`
- Admin Portal login: `http://localhost/isaac_arch/portal/login.php`

## Admin Login (default)
- Username: `admin`
- Password: `admin123`

## What you can do as Admin
- Add student records (Name, Reg No, Class, Age)
- View all students
- Add announcements
- View announcements
- Logout

## Troubleshooting
- If you see 404 errors, check you placed the folder in `C:/xampp/htdocs/isaac_arch/`.
- Make sure Apache and MySQL are running in XAMPP.
- If database connection fails, open `config.php` and verify credentials.

## Notes
- This is an offline prototype. For production you must:
  - Use hashed passwords
  - Add input validation and prepared statements to prevent SQL injection
  - Use file uploads stored safely if needed
  - Move DB credentials to secure config