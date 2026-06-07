# Zyvora Store

Zyvora is a Laravel-powered ecommerce store with a customer storefront, secure checkout flow, SSLCommerz payment integration, and an admin panel for managing products, orders, homepage content, reports, reviews, coupons, and customer activity.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade, Bootstrap 5, custom CSS, Vite
- **Styling:** Bootstrap, Tailwind CSS 4 tooling, custom Zyvora theme styles
- **Database:** MySQL
- **Auth:** Laravel session authentication with separate customer and admin flows
- **Payments:** SSLCommerz integration with success, fail, cancel, retry, and IPN handling
- **Storage:** Laravel public storage for product, gallery, hero, and profile images
- **Testing:** PHPUnit feature and unit tests

## Main Features

- Premium storefront homepage with hero, categories, trending products, editorial showcases, announcements, newsletter, and curated homepage sections.
- Product browsing with product listing, category pages, search, product detail pages, image galleries, related products, and SEO metadata.
- Customer account system with registration, login, dashboard, profile update, password update, profile picture/avatar selection, saved addresses, notifications, account activity, wishlist, reviews, and order history.
- Cart and checkout flow with saved-address autofill, coupon support, cash on delivery, online payment flow, order confirmation, payment result page, and payment retry.
- Order management with order items, order status, payment status, cancellation requests, and invoice view.
- Admin panel with dedicated admin login, dashboard metrics, products, categories, hero content, homepage sections, editorial showcases, announcement messages, orders, reports, customers, reviews, and coupons.
- Security and reliability basics including route middleware separation, throttled login/register/newsletter routes, safe image upload validation, security headers middleware, sitemap, custom error pages, and automated tests.

## Screenshots

### Homepage Hero Section With Announcement Bar

![Zyvora Homepage Hero Section With Announcement Bar](docs/Sreenshot/Homepage%20Hero%20Section%20with%20Announcement%20bar.png)

### Featured Categories

![Zyvora Featured Categories](docs/Sreenshot/Featured%20Categories.png)

### Editorial Section

![Zyvora Editorial Section](docs/Sreenshot/Editorial%20Section.png)

### Trending Products

![Zyvora Trending Products](docs/Sreenshot/Trending%20Products.png)

### Best Sellers

![Zyvora Best Sellers](docs/Sreenshot/Best%20Sellers.png)

### New Arrivals

![Zyvora New Arrivals](docs/Sreenshot/New%20Arrivals.png)

### Footer

![Zyvora Footer](docs/Sreenshot/Footer.png)

## Project Structure

```text
app/
  Http/Controllers/     Customer, storefront, payment, and admin controllers
  Http/Middleware/      Admin/customer guards and security headers
  Models/               Eloquent models for products, orders, users, payments, coupons, and content
  Services/             SSLCommerz and customer experience services
database/
  migrations/           MySQL schema definitions
  seeders/              Starter data for admin, categories, products, homepage sections
resources/
  css/app.css           Main Zyvora theme styles
  js/app.js             Bootstrap and storefront interactions
  views/                Blade templates for frontend, admin, layouts, partials, and errors
routes/
  web.php               Web, customer, payment, and admin routes
docs/
  SECURITY_AND_DEPLOYMENT_CHECKLIST.md
```

## Local Setup

Clone or open the project, then install PHP and Node dependencies:

```bash
composer install
npm install
```

Create the environment file:

```bash
cp .env.example .env
php artisan key:generate
```

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Configure the database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zyvora_store
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and seeders:

```bash
php artisan migrate --seed
```

Create the public storage link:

```bash
php artisan storage:link
```

Build frontend assets:

```bash
npm run build
```

Start the local app:

```bash
php artisan serve
```

For frontend development with hot reload:

```bash
npm run dev
```

## Useful Commands

```bash
php artisan test
npm run build
php artisan route:list
php artisan migrate:status
php artisan optimize:clear
```

Production optimization commands:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

## Environment Notes

Important local `.env` values:

```env
APP_NAME=Zyvora
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

CACHE_STORE=database
QUEUE_CONNECTION=database
SESSION_DRIVER=database
MAIL_MAILER=log
```

Before production launch:

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set `APP_URL` to the real domain.
- Use a private production database user.
- Set `SESSION_ENCRYPT=true`.
- Set `SESSION_SECURE_COOKIE=true` after HTTPS is active.
- Add real SSLCommerz credentials only in `.env`.
- Run tests and build assets before deployment.

See [Security And Deployment Checklist](docs/SECURITY_AND_DEPLOYMENT_CHECKLIST.md) before launch.

## SSLCommerz Setup

Keep payment credentials in `.env`:

```env
SSLCOMMERZ_ENABLED=false
SSLCOMMERZ_SANDBOX=true
SSLCOMMERZ_STORE_ID=
SSLCOMMERZ_STORE_PASSWORD=
SSLCOMMERZ_CURRENCY=USD
```

Use sandbox mode until success, fail, cancel, retry, and IPN flows are verified.

## Testing Status

The project includes feature and unit tests for authentication, admin flows, store management, checkout, orders, payments, wishlist, product gallery, product details, customer experience, SEO/business pages, legacy redirects, homepage, profile, security, and reliability.

Run all tests:

```bash
php artisan test
```

## Current Health Check

Last verified locally:

- Laravel routes loaded successfully.
- All migrations were applied.
- Production route cache completed successfully.
- Frontend production build completed successfully.
- Test suite passed.
- Laravel cache/config/routes/views were safely cleared after verification.

## Launch Checklist

- Verify homepage, products, categories, cart, checkout, login, register, dashboard, and admin login in browser.
- Verify admin product create, edit, delete, and image gallery upload.
- Verify customer wishlist, review, address, profile picture, notification, order, and cancellation flows.
- Verify coupon discount calculations.
- Verify SSLCommerz sandbox payment success, fail, cancel, retry, and IPN.
- Back up database before production migration.
- Back up `storage/app/public` because user and product images live there.
- Monitor `storage/logs` after launch.

## License

Copyright (c) 2026 Zyvora. All rights reserved.

This project is proprietary. You may not copy, modify, distribute, or use this code without written permission from the owner.

This project is built with Laravel, which is open-sourced under the MIT license.
