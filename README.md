# Azmall Az

E-commerce website built with PHP.

## Requirements

- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled (XAMPP recommended)

## Installation

1. Clone or copy the project to your web server directory:
   ```
   c:\xampp\htdocs\azmall
   ```

2. Create a MySQL database:
   ```sql
   CREATE DATABASE azmall CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Configure the admin panel:
   ```bash
   cd admin
   cp .env.example .env
   ```

   Edit `.env` with your database credentials:
   ```
   DB_DATABASE=azmall
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Run database migrations:
   ```bash
   php admin/tools/migrate.php
   ```

5. Create an admin user:
   ```bash
   php admin/tools/seed_admin.php
   ```

## Project Structure

```
azmall/
├── admin/              # Admin panel
│   ├── categories/     # Category management
│   ├── posts/          # Blog post management
│   ├── comments/       # Comment management
│   ├── media/          # Media library
│   ├── team/           # Team members management
│   ├── tools/          # CLI tools (migrate, seed)
│   ├── lib/            # Core libraries
│   └── views/          # Admin templates
├── assets/             # Frontend assets
│   ├── css/
│   ├── js/
│   └── images/
├── includes/           # Shared PHP includes
│   ├── head.php
│   ├── header.php
│   ├── footer.php
│   └── scripts.php
├── index.php           # Homepage
├── shop.php            # Shop page
└── .htaccess           # URL rewriting
```

## URLs

- Frontend: `http://localhost/azmall/`
- Admin Panel: `http://localhost/azmall/admin/`

## Features

- Responsive e-commerce frontend
- Admin panel for content management
- Blog with categories and comments
- Media library for image uploads
- Team member management
- Multi-language support (AZ, RU, EN)
