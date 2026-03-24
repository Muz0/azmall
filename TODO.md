# Jobs To Be Done

> **Business model**: Product catalog + lead generation (not full e-commerce)
> **Languages**: AZ / RU / EN (DB fields per language)
> **Ordering**: Cart + per-product inquiry → WhatsApp redirect
> **User accounts**: Decide later

## Phase 1: Foundation ✅

- [x] Finish rebranding MotoBaku → Azmall (namespace: `Azmall\Admin`)
- [x] Update admin/.env.example with Azmall defaults
- [x] Create shared DB connection for frontend (`includes/db.php`)
- [x] Create language helper (`includes/lang.php`) — detect from URL param/cookie, default AZ
- [ ] Add .htaccess security (block direct access to admin/lib, admin/.env)
- [x] Convert remaining static .html pages to .php

## Phase 2: Product Management (Admin) ✅

- [x] Add new tables to migrate.php: product_categories, products, product_category_pivot, product_images, product_variants, product_attributes
- [x] Create ProductRepository in admin/lib/ (CRUD, pagination, search, filter)
- [x] Create ProductCategoryRepository in admin/lib/ (CRUD, tree with parent_id)
- [x] Build admin CRUD: admin/product-categories/ (index, create, edit, delete)
- [x] Build admin CRUD: admin/products/ (index, create, edit, delete) with multilang, variants, images, attributes, categories
- [x] Add Products & Product Categories to admin sidebar/topbar nav
- [x] Update admin dashboard with product stats
- [x] Create seed_products.php with sample data

## Phase 3: Dynamic Frontend ✅

- [x] Language system: `?lang=az` URL param, cookie persistence, `lang('key')` helper
- [x] Header: language switcher (AZ | RU | EN)
- [x] shop.php — load products from DB with pagination, category/price/search filters, sorting
- [x] shop-single.php — product detail with gallery, variants, specs, "Order now" button
- [x] index.php — multilang support, shop links
- [x] blogs.php — DB-driven blog listing with pagination (lightweight queries)
- [x] blog.php — single blog page with `?slug=` param, sidebar with recent posts
- [x] Clickable product/blog cards (stretched-link pattern)
- [x] Frontend asset optimization (removed unused jQuery UI, Font Awesome, SmoothScroll, vanilla-tilt; conditional Swiper loading)

## Phase 4: Cart & WhatsApp Ordering (Partial)

- [x] localStorage-based cart (add product with variant, update qty, remove)
- [x] cart.php — dynamic cart page with totals, multilang
- [x] Per-product "Order now" button → WhatsApp with product info
- [ ] checkout.php — simple form (name, phone, address, note) → WhatsApp redirect
- [ ] WhatsApp redirect: pre-filled message with full order summary from cart
- [ ] Save all orders to `orders` table (requires orders migration)

## Phase 5: Order Management (Admin)

- [ ] Add `orders` table to migrate.php
- [ ] Create OrderRepository in admin/lib/
- [ ] Build admin: admin/orders/ (index, view, update status)
- [ ] Order status workflow: new → confirmed → completed → cancelled
- [ ] Dashboard: new orders count, recent orders

## Polish & Deploy

- [ ] Add gzip compression to .htaccess
- [ ] .htaccess security: block direct access to admin/lib, admin/.env
- [ ] Image optimization / lazy loading
- [ ] SEO meta tags on dynamic pages
- [ ] 404 error page
- [ ] Test on Namecheap shared hosting
- [ ] Configure production .env
- [ ] Set file permissions (chmod 755 storage/uploads)

## API Status

All API endpoints deprecated (410 Gone) — frontend uses direct DB queries via repositories (SSR). Files kept but disabled:
- api/blog.php, api/blogs.php
- api/product.php, api/products.php, api/product-categories.php
- api/team.php
- api/comments/get.php, api/comments/push.php

## Cleanup (safe to delete)

- [ ] `assets/css/magnific-popup.css` — never loaded
- [ ] `assets/css/font-awesome.min.css` — never loaded
- [ ] `assets/css/select2.min.css` — never loaded
- [ ] `assets/css/flatpickr.min.css` — never loaded
- [ ] `assets/css/jquery-ui.min.css` — never loaded
- [ ] `checkout.php` — dead stub, no backend logic
- [ ] `profile.php` — dead stub, no backend logic

## Backlog

- [ ] Customer accounts (registration, login, order history)
- [ ] Email notifications to admin on new orders
- [ ] Contact form (save to DB or send email)
- [ ] Wishlist
- [ ] Product reviews/ratings
- [ ] Coupon/discount codes
- [ ] Payment gateway integration
- [ ] Admin audit log
- [ ] Sitemap.xml generation
