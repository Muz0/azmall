# CLAUDE.md

## Project Overview

**Azmall Az** — E-commerce website for Namecheap shared hosting.
Pure PHP 8 + MySQL + Apache. No frameworks, no Composer, no Node.

## Tech Stack

- **Frontend**: Bootstrap 5, jQuery, Swiper.js (homepage only)
- **Backend/Admin**: Plain PHP 8, PDO, session-based auth, CSRF protection
- **Database**: MySQL 5.7+ with utf8mb4
- **Namespace**: `Azmall\Admin`
- **Multilang**: AZ / RU / EN via `includes/lang.php` (URL param + cookie)

## Project Structure

- `admin/` — Admin panel CMS
  - `lib/` — Core classes: Auth, Database, CSRF, Validation, Repositories (Post, Product, ProductCategory, Comment, Team)
  - `views/` — Layout templates (header, footer, flash)
  - `posts/`, `categories/`, `comments/`, `media/`, `team/`, `products/`, `product-categories/` — CRUD controllers
  - `tools/` — CLI: migrate.php, seed_admin.php, seed_blog.php
  - `bootstrap.php` — Entry point: loads env, config, sessions, services
  - `config.php` — App config from .env
  - `helpers.php` — Global helper functions
- `api/` — REST API endpoints (all deprecated, return 410 Gone)
- `assets/` — Frontend CSS/JS/images
- `includes/` — Shared PHP includes (head, header, footer, scripts, db, lang, breadcrumb)
- Root `.php` files — Frontend pages

## Frontend Pages

All frontend pages use direct DB queries via repositories (SSR). No API calls.

- `index.php` — Homepage with banner slider
- `shop.php` — Product listing with filters, pagination, search
- `shop-single.php` — Single product (`?slug=`)
- `blogs.php` — Blog listing with pagination (lightweight queries)
- `blog.php` — Single blog post (`?slug=`)
- `cart.php` — Shopping cart (localStorage-based)
- `about.php`, `contact.php` — Static pages

## Key Patterns

- **Admin controllers**: `require __DIR__ . '/../bootstrap.php';`
- **Frontend pages**: `require_once __DIR__ . '/includes/db.php';` + `require_once __DIR__ . '/includes/lang.php';` + repository
- Services: `app('db')`, `app('posts')`, `app('auth')`, etc.
- Config: `config('db.host')`, env: `env('DB_HOST')`
- Language: `lang('key')`, `lang_field('name')` → `name_az`, `lang_url('shop.php')`, `current_lang()`
- Flash messages: `flash('success', 'message')`
- Validation: `Azmall\Admin\Validation::make($rules)`
- CSRF: `Azmall\Admin\CSRF::field()` in forms, `CSRF::verify()` on POST
- Lightweight DB queries: `paginate(..., lightweight: true)` skips content columns and category joins for listing pages

## Commands

```bash
# Setup
cp admin/.env.example admin/.env
php admin/tools/migrate.php
php admin/tools/seed_admin.php

# Optional seeders
php admin/tools/seed_blog.php
php admin/tools/seed_comments.php
```

## URLs

- Frontend: `http://localhost/azmall/`
- Admin: `http://localhost/azmall/admin/`

## Constraints

- Must work on Namecheap shared hosting (no SSH, no Composer, no Node runtime)
- No external PHP dependencies — everything is self-contained
- Apache .htaccess for URL rewriting (strips .php extensions)
- Admin .env file holds DB credentials — never commit it

## Database

- Default DB name: `azmall` (configurable via .env)
- Tables created by `admin/tools/migrate.php`
- Tables: users, posts, categories, post_categories, comments, team_members, media, products, product_categories, product_category_pivot, product_images, product_variants, product_attributes
