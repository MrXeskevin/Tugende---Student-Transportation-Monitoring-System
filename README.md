# Campus Connect - Student Transportation System

## Table of Contents
- [Project Overview](#project-overview)
- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation Guide](#installation-guide)
- [Configuration](#configuration)
- [Usage](#usage)
- [File Structure](#file-structure)
- [Database Schema](#database-schema)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

## Project Overview
Campus Connect is a comprehensive web application developed for Mbarara University of Science and Technology (MUST) to provide real-time student transportation monitoring. The system enables students to track university buses, view schedules, receive notifications, and contact support.

## Features

### Student Features
- User registration and authentication
- Real-time bus tracking with Google Maps integration
- Interactive map with bus locations and routes
- View and filter bus schedules
- Receive real-time notifications
- Contact support form
- Personal profile management

### Admin Features
- Dashboard with system overview
- User management (view/delete)
- Bus management (add/edit/delete)
- Route management (add/edit/delete)
- Schedule management
- Notification broadcasting
- Contact message management

## System Requirements
- Web Server: XAMPP, WAMP, or LAMP
- PHP: 7.4 or higher
- MySQL: 5.7 or higher
- Web Browser: Chrome, Firefox, Safari, or Edge (latest versions)
- Google Maps API Key (for map functionality)

## Installation Guide

### Prerequisites
1. Install XAMPP/WAMP/LAMP server
2. Ensure PHP and MySQL are properly configured
3. Enable the following PHP extensions: PDO, PDO_MySQL, JSON, mbstring

### Setup Steps
1. **Extract Files**
   - Extract all files to your web server's root directory (e.g., `htdocs/campus-connect/`)

2. **Start Services**
   - Start Apache and MySQL from your XAMPP/WAMP control panel

3. **Database Setup**
   - Open a web browser and navigate to: `http://localhost/campus-connect/setup_database.php`
   - The script will automatically create the database and populate it with sample data

4. **Configure Application**
   - Open `includes/config.php`
   - Update the database credentials if needed:
     ```php
     define('DB_SERVER', 'localhost');
     define('DB_USERNAME', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'campus_connect');
     ```
   - Add your Google Maps API Key:
     ```php
     define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');
     ```
   
5. **Access from Mobile (LAN/Wi-Fi)**
   - Find your computer's IP address (ipconfig on Windows, ifconfig on Mac/Linux)
   - On mobile devices connected to the same network, visit `http://YOUR_IP/CampConne/`
   - The system uses relative paths for full mobile compatibility

## Configuration

### Email Configuration
To enable email notifications, update the following in `includes/config.php`:
```php
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_USERNAME', 'your_email@example.com');
define('SMTP_PASSWORD', 'your_email_password');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
```

### Timezone Configuration
Set your timezone in `includes/config.php`:
```php
date_default_timezone_set('Africa/Kampala');
```

## Usage

### Accessing the Application
The system uses relative paths, so you can access it from:
- **Local**: `http://localhost/CampConne/` (or your folder name)
- **LAN**: `http://192.168.x.x/CampConne/` (replace with your IP)
- **Wi-Fi Network**: Any device on the same network

Pages available:
- Homepage: `index.php`
- Student Login: `login.php`
- Student Signup: `signup.php`
- About: `about.php`
- Contact: `contact.php`
- FAQs: `faqs.php`
- Help: `help.php`
- Admin Panel: `admin/dashboard.php`

### Demo Accounts
**Admin Account**
- Email: admin@must.ac.ug
- Password: admin123

**Student Account**
- Email: student@must.ac.ug
- Password: Student123

## File Structure

### Root Directory
- `index.php` - The main entry point that serves as the application's homepage. Displays an overview of the system features, latest announcements, and quick access to key functionalities. Integrates with the header and footer includes for consistent layout.

- `index_static.html` - A lightweight, non-PHP version of the homepage that serves as a fallback when server-side processing is unavailable. Contains essential information about the transportation system and contact details.

- `login.php` - Handles user authentication with secure session management. Validates credentials against the database, implements CSRF protection, and manages password hashing. Redirects users based on their role (admin/student).

- `login_simple.php` - A streamlined version of the login page with minimal dependencies, used as a backup authentication method. Includes basic validation and session handling.

- `signup.php` - Registration page for new users. Collects student information, validates input, creates new user accounts with proper password hashing, and sends welcome emails. Includes duplicate checking for email and student IDs.

- `logout.php` - Securely terminates user sessions, clears authentication tokens, and redirects to the login page. Implements proper session destruction and cookie handling.

- `dashboard.php` - The central hub for students, displaying real-time bus information, upcoming schedules, and quick access to all features. Includes dynamic content loading via AJAX for optimal performance.

- `map.php` - Interactive Google Maps interface showing real-time bus locations, routes, and stops. Implements WebSocket connections for live updates and includes features like route selection and estimated arrival times.

- `schedules.php` - Displays comprehensive bus schedules with filtering options by route, day of week, and time. Includes a responsive timetable and integration with the map for visual route representation.

- `profile.php` - User profile management interface where students can update their personal information, change passwords, and manage notification preferences. Implements form validation and secure password updates.

- `contact.php` - Secure contact form for submitting support requests. Includes anti-spam measures, file upload handling, and automatic email notifications to administrators.

- `notifications.php` - Displays a chronological list of system notifications and alerts. Supports marking notifications as read and filtering by notification type.

- `privacy.php` - Comprehensive privacy policy page detailing data collection, storage, and usage practices in compliance with relevant regulations.

- `setup_database.php` - Installation script that creates and populates the database schema. Includes table creation, default admin user setup, and sample data generation for testing purposes.

### Admin Section (`/admin/`)
- `dashboard.php` - Comprehensive admin dashboard providing system overview with key metrics, recent activities, and quick access to management functions. Includes real-time statistics on users, buses, and active routes with interactive charts and graphs.

- `users.php` - Complete user management system for administrators. Enables viewing, searching, and managing all user accounts. Features include user role assignment, account status toggling, and detailed user activity logs. Implements role-based access control to ensure proper permissions.

- `buses.php` - Fleet management interface for maintaining the university's bus inventory. Tracks bus details including registration numbers, capacity, maintenance schedules, and current status. Includes features for adding new buses, updating specifications, and marking buses as active/inactive.

- `routes.php` - Route planning and management system. Allows administrators to define bus routes, set waypoints, and configure stop sequences. Includes map integration for visual route creation and editing, with support for multiple route types and schedules.

- `schedules.php` - Advanced schedule management with a drag-and-drop interface. Enables creation of complex bus timetables with support for different schedules on weekdays, weekends, and holidays. Includes features for bulk editing and schedule exceptions.

- `notifications.php` - System-wide notification center for broadcasting important messages to users. Supports targeted notifications by user groups, scheduled delivery, and rich text formatting. Tracks delivery status and read receipts.

- `messages.php` - Centralized inbox for managing all contact form submissions and support tickets. Features include ticket assignment, status tracking, internal notes, and email integration for responding to user inquiries.

- `simulate_positions.php` - Development and testing tool that simulates bus movements along defined routes. Useful for testing real-time tracking features without requiring physical buses. Includes adjustable speed controls and route visualization.

### API Endpoints (`/api/`)
- `locations.php` - RESTful API endpoint that serves real-time bus location data in JSON format. Implements WebSocket connections for live updates, supports filtering by route and bus ID, and includes rate limiting and authentication. Returns comprehensive location data including coordinates, speed, heading, and estimated arrival times.

- `search.php` - Powerful search API that provides autocomplete and full-text search across multiple data types including routes, stops, and schedules. Implements fuzzy matching, result ranking, and supports location-based search. Used by the frontend for the main search functionality and route planning features.

### Includes (`/includes/`)
- `config.php` - Central configuration file containing all system settings, database credentials, API keys, and environment-specific configurations. Implements secure credential management and provides a single source of truth for application settings across all components.

- `auth.php` - Comprehensive authentication and authorization module. Handles user sessions, role-based access control, password hashing, and CSRF protection. Implements security best practices including brute force protection and session fixation prevention.

- `classes.php` - Core object-oriented classes including DatabaseHandler, User, Bus, Route, and Notification classes. Implements the business logic and data access layer of the application following the MVC pattern.

- `functions.php` - Collection of utility functions used throughout the application. Includes input validation, data sanitization, string manipulation, date formatting, and other helper functions. Organized into logical namespaces for better code organization.

- `header.php` - Template for the common header section included in all pages. Contains the main navigation, user menu, and responsive design elements. Manages dynamic page titles and includes necessary meta tags and CSS/JS dependencies.

- `footer.php` - Common footer template with copyright information, quick links, and JavaScript includes. Implements lazy loading for non-critical scripts and includes the main application initialization code.

### Assets (`/assets/`)
- `styles.css` - Custom CSS framework replacing Bootstrap. Implements responsive design using Flexbox and Grid, custom components (buttons, cards, forms, alerts), and mobile-first approach. Optimized for performance without external dependencies.
  
- `/css/`
  - `style.css` - Legacy stylesheet (kept for compatibility with older pages)
  - `style_static.css` - Static page styles

- `/js/`
  - `main.js` - Core JavaScript file that initializes all interactive components. Implements AJAX form handling, real-time updates, and UI interactions. Organized into modules for better code organization and follows modern ES6+ standards.
  - `script_static.js` - Minimal JavaScript for static pages. Includes only essential functionality that works without server-side dependencies, ensuring basic interactivity is maintained in all scenarios.

### Database
- `DATABASE_FIX.txt` - Comprehensive documentation of the database schema including table structures, indexes, and relationships. Contains SQL migration scripts for version control and detailed notes on database optimization strategies. Includes sample queries and performance tuning recommendations.

- `FILES_INDEX.txt` - Automatically generated index of all project files with their respective purposes and last modified dates. Used for version control and deployment verification. Includes file hashes for integrity checking and dependency mapping.

## Database Schema
The database consists of the following tables:
- `users` - Stores user accounts and authentication data
- `buses` - Contains bus information
- `routes` - Defines bus routes
- `schedules` - Bus schedules and timings
- `notifications` - System notifications
- `contacts` - Contact form submissions
- `user_sessions` - Active user sessions

## Troubleshooting

### Common Issues
1. **Database Connection Failed**
   - Verify database credentials in `includes/config.php`
   - Ensure MySQL service is running
   - Check if the database was created successfully

2. **Google Maps Not Loading**
   - Verify your Google Maps API key
   - Ensure the API key has the required permissions
   - Check browser console for JavaScript errors

3. **Permission Issues**
   - Ensure the `uploads/` directory is writable (chmod 755)
   - Check PHP error logs for specific error messages

## Contributing
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License
This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments
- Mbarara University of Science and Technology (MUST)
- Google Maps JavaScript API
- Font Awesome Icons

---
**Note**: This is a student project developed for educational purposes. For production use, ensure all security measures are properly implemented, especially regarding user authentication and data protection.
