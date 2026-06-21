# Zym Fitness

PHP Bootstrap AngularJS MySQL gym fitness project with public website and admin panel.

## Setup

1. Start WAMP Apache and MySQL.
2. Import `database.sql` in phpMyAdmin, or run:

   ```powershell
   & 'C:\wamp\bin\mysql\mysql5.7.40\bin\mysql.exe' --user=root --host=127.0.0.1 --port=3307 --execute="SOURCE C:/wamp/www/PHP_Bootstrap_AngularJS_MySQL_Gym/database.sql"
   ```

3. Open the public website:

   ```text
   http://localhost/PHP_Bootstrap_AngularJS_MySQL_Gym/index.php
   ```

4. Open the admin panel:

   ```text
   http://localhost/PHP_Bootstrap_AngularJS_MySQL_Gym/admin/login.php
   ```

## Admin Login

```text
Username: admin
Password: admin123
```

## Features

- Public gym website
- Membership plans
- Trainer section
- Program section
- Testimonials section
- Gallery images from `assets/images`
- AngularJS member listing API
- Admin login
- Dashboard counters
- Member add/edit/delete
- Plan add/edit/delete
- Contact enquiry management
