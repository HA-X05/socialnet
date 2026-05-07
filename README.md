# Social Network Web Application

A premium social network application built with PHP and MySQL.

## Tech Stack
- **Backend**: PHP
- **Database**: MySQL
- **Web Server**: Nginx (Recommended)
- **OS**: Linux (Recommended)

## Project Structure
- `/admin/newuser.php`: Admin interface to create new users.
- `/socialnet/signin.php`: Login page.
- `/socialnet/index.php`: Home page / Dashboard.
- `/socialnet/setting.php`: Profile settings page.
- `/socialnet/profile.php`: User profile page.
- `/socialnet/about.php`: Static info page.
- `/socialnet/signout.php`: Logout handler.
- `/socialnet/includes/`: Shared logic and components.
- `/socialnet/css/`: Premium styling.
- `db.sql`: Database schema.

## Installation & Setup

1. **Database Setup**:
   - Create a MySQL database named `socialnet`.
   - Import `db.sql` to create the `account` table.
   - Update `socialnet/includes/config.php` with your database credentials.

2. **Web Server Configuration (Nginx)**:
   Ensure your Nginx configuration points to the project root and handles PHP files.
   ```nginx
   server {
       listen 80;
       server_name localhost;
       root /path/to/project;

       index index.php index.html;

       location / {
           try_files $uri $uri/ =404;
       }

       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/var/run/php/php-fpm.sock;
       }
   }
   ```

3. **Usage**:
   - Access `/admin/newuser.php` to create your first user.
   - Go to `/socialnet/signin.php` to login.

## Extended Features
- **Premium UI**: Modern dark-themed design with glassmorphism effects and responsive layouts.
- **Secure Passwords**: Uses `password_hash` and `password_verify` for secure credential storage.
- **Dynamic Profiles**: Integrated query string handling for viewing different user profiles seamlessly.
- **Responsive Design**: Fully optimized for mobile, tablet, and desktop views.
