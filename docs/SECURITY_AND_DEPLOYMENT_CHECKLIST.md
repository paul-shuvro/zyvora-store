# Zyvora Security And Deployment Checklist

Use this before launch and after any major production change.

## Production Environment

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set `APP_URL=https://your-domain.com`.
- Use a strong generated `APP_KEY`.
- Use a private database user with only the permissions Zyvora needs.
- Keep `.env` outside public access and never commit real secrets.
- Set `LOG_STACK=daily` and keep `LOG_LEVEL=error` or `warning` in production.
- Set `SESSION_ENCRYPT=true`.
- Set `SESSION_SECURE_COOKIE=true` after HTTPS is active.
- Keep `SESSION_HTTP_ONLY=true`.
- Keep `SESSION_SAME_SITE=lax`.
- Start from `.env.production.example` when preparing the live server, then fill real secrets on the server only.
- Never commit the live `.env` file or production database backup.

## Hosting, Domain, And SSL

- Point the domain DNS to the hosting server.
- Set the web root/document root to the Laravel `public` directory, not the project root.
- Enable HTTPS with a valid SSL certificate before accepting real customer data or payments.
- Redirect HTTP traffic to HTTPS after SSL is active.
- Confirm the production domain matches `APP_URL`.
- Confirm `/storage` is accessible after running `php artisan storage:link`.

## Storage Permissions

- Ensure Laravel can write to `storage`.
- Ensure Laravel can write to `bootstrap/cache`.
- Ensure uploaded files are stored under `storage/app/public`.
- Ensure `public/storage` is linked to `storage/app/public`.
- Keep uploaded files non-executable.

## Admin And Customer Security

- Admin users must sign in through `/admin/login`.
- Customer users must sign in through `/login`.
- Customer and admin routes are separated by middleware.
- Login, register, and admin login routes are rate-limited.
- Product, category, hero, profile, and gallery uploads accept only safe raster images.
- Admin destructive actions should always be reviewed before submit.

## Payment Security

- Keep SSLCommerz credentials only in `.env`.
- Keep sandbox enabled until real live credentials are ready.
- Online payment status is controlled by gateway validation/IPN, not manual admin edits.
- Test success, fail, cancel, retry, and IPN flows before launch.
- Keep Cash on Delivery enabled as a fallback while online payment is being verified.

## Backups

- Take a database backup before deployment.
- Take a database backup before running new migrations.
- Back up `storage/app/public` because product/gallery/profile images live there.
- Keep at least one off-device backup copy.
- Test restoring a backup before launch.

Suggested local MySQL backup command:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root --result-file=backups\zyvora_store_backup.sql zyvora_store
```

Suggested public uploads backup:

```powershell
Compress-Archive -Path storage\app\public -DestinationPath backups\zyvora_public_uploads.zip
```

## Launch Verification

- Run `php artisan optimize:clear`.
- Run `php artisan migrate --force`.
- Run `php artisan test`.
- Run `npm run build`.
- Run `php artisan config:cache`.
- Run `php artisan route:cache`.
- Run `php artisan view:cache`.
- Run `php artisan about`.
- Verify `/`, `/products`, `/cart`, `/login`, `/admin/login`, `/checkout`, and `/dashboard`.
- Verify admin product create/edit/delete.
- Verify cart, wishlist, checkout, order, payment result, cancellation, review, notification, and profile flows.

## Post Launch

- Monitor `storage/logs` for errors without sharing logs publicly.
- Rotate API/payment credentials if they are exposed.
- Keep Laravel, PHP, and npm dependencies updated after testing locally.
- Review admin accounts regularly and remove unused access.
