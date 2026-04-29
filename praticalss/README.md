# MSSN Al-Qalam University Katsina - Activity Management System

## Overview
A PHP and MySQL web platform for managing MSSN activities, announcements, resources, member access, Islamic calendar views, and prayer times.

## Stack
- Frontend: HTML, Tailwind CSS, JavaScript
- Backend: Core PHP
- Database: MySQL

## Current Features
- Public landing page with live announcement and activity previews
- Registration, login, logout, and role-based access control
- Automatic first-user admin bootstrap on a fresh installation
- Admin dashboard with management pages for:
  - Activities
  - Announcements
  - Resources
  - Users and role updates
- Member dashboard with access to:
  - Activities
  - Announcements
  - Resource library
  - Islamic calendar
  - Prayer timetable for Katsina

## Project Structure
- `public/` - Landing page
- `user/` - Authentication and member-facing pages
- `admin/` - Administrator dashboard and management pages
- `backend/` - Database connection, shared helpers, feeds, and utilities
- `assets/` - Tailwind CSS, JavaScript, and uploaded resources

## Setup
1. Import `backend/database.sql` into MySQL.
2. Update `backend/db.php` with your database credentials if needed.
3. Place the project in your web server directory such as `htdocs`.
4. Open `http://localhost/praticalss/public/`.

## Admin Access
- On a new installation, the first registered account is created as `admin`.
- All later registrations are created as `member`.
- Existing user roles can be changed from the admin user management page.

## Notes
- Uploaded files are stored in `assets/uploads/`.
- Hijri dates are generated algorithmically in PHP.
- Prayer times are calculated for Katsina, Nigeria using fixed local parameters.

## Verification
- PHP lint run across all project files with no syntax errors.
 ## admin login 
 Email: admin@mssn.com
Password: password
