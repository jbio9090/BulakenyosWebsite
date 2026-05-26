# Bulakenyo's 

![Bulakenyo's Website Screenshot](./readme_res/bulakenyos_hero.png)

This is a restaurant website made by Raphael Dela Cruz and John Allenver Belila for Bulakenyo's. 

## Features

- Reviews can be submitted by users and go into `reviewsPending`. It must be **approved by an admin** in the dashboard before appearing publicly.
- Admin can edit the menu and read the submitted reviews by the users. 
- Users can find the location via a map.


## Accessing the App

| URL | Description |
|---|---|
| `/index.php` | Public homepage |
| `/menu.php` | Menu page |
| `/reviews.php` | Submit a review |
| `/testimonials.php` | View approved reviews |
| `/locations.php` | Branch locations |
| `/contacts.php` | Contact info |
| `/admin/` | Admin login |


--

# Setup Steps

Requirements

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Apache (recommended) or Nginx
- PHP extensions: `mysqli`, `fileinfo`

### 1. Clone / Upload Files

Upload all project files to your web server's document root (e.g. `/var/www/html/` or `public_html/`).

### 2. Create the Database

Create a new MySQL database and import the migration file:

```bash
mysql -u your_user -p your_database < migration.sql
```

### 3. Configure the DB Connection

Create `includes/db.php` with your database credentials:

```php
<?php
$con = new mysqli("localhost", "your_user", "your_password", "your_database");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
```

### 4. Create the Admin Account

The migration seeds a placeholder admin. Replace it with a real account — run this once (you can use `admin/text.php` as a reference or just do it in PHP directly):

```php
<?php
echo password_hash("your_secure_password", PASSWORD_DEFAULT);
```

Then update the admins table:

```sql
UPDATE admins SET username = 'your_username', password_hash = 'the_hash_above' WHERE id = 1;
```


### 5. Set Upload Directory Permissions

The app saves uploaded images to these folders. Make sure they're writable by the web server:

```bash
chmod 755 res/images/menu/
chmod 755 res/images/pfp/
chmod 755 res/images/pfp/temp/
```

Also make sure a default fallback image exists:

```
res/images/pfp/Default_pfp.jpg
res/images/menu/Default_menu.png
```

### 6. Configure auth.php

Make sure `includes/auth.php` starts a session and defines `require_admin_login()`. A minimal example:

```php
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_admin_login() {
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: /admin/index.php');
        exit;
    }
}
```

