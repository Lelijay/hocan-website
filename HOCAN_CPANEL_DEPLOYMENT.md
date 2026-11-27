# Taking HOCAN live on cPanel

A step by step runbook. Follow it in order; each section ends with something
you can check, so a mistake is caught where it happens rather than in front of
a visitor.

Throughout, replace:

- `USER` with your cPanel account name, for example `hocanorg`
- `hocan.org` with the real domain
- `APP` with the folder holding the application, `/home/USER/hocan`

---

## 0. What you need before starting

- cPanel with Terminal or SSH access. Without it, several steps (composer,
  artisan) have to be run through "Setup PHP Composer" and cron, which is slow
  and error prone.
- PHP 8.3 or 8.4. Do not use 8.5 - Laravel 11 supports up to 8.4 and emits
  deprecation warnings on 8.5.
- MySQL database and user.
- The domain's DNS already pointing at the host, and AutoSSL available.
- Paystack live keys, and M-Pesa Daraja production credentials when you are
  ready to accept payments.

---

## 1. PHP version and extensions

cPanel > MultiPHP Manager: select the domain, set PHP 8.3 or 8.4.

cPanel > MultiPHP INI Editor, or Select PHP Version > Extensions. These must be
enabled:

    bcmath, ctype, curl, dom, fileinfo, gd, intl, json, mbstring, openssl,
    pdo, pdo_mysql, tokenizer, xml, zip

`fileinfo` and `gd` matter: uploads are validated and resized with them.

---

## 2. Create the database

cPanel > MySQL Databases:

1. Create database `USER_hocan`.
2. Create user `USER_hocan` with a long random password (32+ characters).
3. Add the user to the database with **All Privileges** for that database only.

Write down the database name, user and password - they go into `.env`.

---

## 3. Get the code onto the server

Preferred, in cPanel Terminal:

    cd ~
    git clone https://github.com/Lelijay/hocan-website.git hocan
    cd hocan
    composer install --no-dev --optimize-autoloader --no-interaction

If the repository cannot be reached from the server, build the release on your
machine instead:

    php artisan optimize:clear
    composer install --no-dev --optimize-autoloader
    # zip the project WITHOUT .env, vendor/, node_modules/, storage logs

then upload the archive with File Manager and extract it to `/home/USER/hocan`,
and still run `composer install --no-dev` on the server so the autoloader is
built for that PHP version.

Do not upload the project into `public_html`. It belongs one level above.

---

## 4. Point the domain at the public folder

This is the single most important step. Only `public/` may be reachable from
the web; `app/`, `config/`, `.env`, `storage/` and `vendor/` must not be.

cPanel > Domains > the domain > Manage > Document Root:

    /home/USER/hocan/public

If your host will not accept a document root outside `public_html`, use this
fallback: upload into `public_html` and keep the `.htaccess` file that ships in
the project root. That file forwards every request into `public/` and refuses
`.env`, `composer.json`, `vendor/` and the other internals. It works, but the
document root route is cleaner and less to get wrong.

Check now: visiting `https://hocan.org/.env` must return 403 or 404, never a
file download. Same for `/composer.json` and `/storage/logs/laravel.log`.

---

## 5. Create the .env file

In cPanel File Manager, enable "Show Hidden Files", then in `/home/USER/hocan`:

1. Copy `.env.production.example` to `.env`.
2. Fill in the database block, `APP_URL`, and the mail block.
3. Generate the key:

       php artisan key:generate --show

   Copy the `base64:...` value into `APP_KEY`. Never reuse a key from another
   site, and never commit it.

Set `ADMIN_PATH` to something unguessable, for example:

    ADMIN_PATH=manage-h0can-2026

That moves the panel from `/admin` to `/manage-h0can-2026`. It is not a
substitute for a strong password, but it removes the first thing an attacker
tries.

---

## 6. Build the database

    php artisan migrate --force
    php artisan db:seed --class=ProjectSeeder --force
    php artisan db:seed --class=ContentBlockSeeder --force

`ProjectSeeder` creates the seven programme pages with their original web
addresses. `ContentBlockSeeder` fills the editable page wording with the
current text. Run the content seeder once - running it again would overwrite
text you have edited in the panel.

Never run `migrate:fresh` on the live site: it drops every table.

---

## 7. Storage and permissions

    php artisan storage:link

That creates `public/storage` pointing at `storage/app/public`, which is where
news and project images live. Without it every uploaded image returns 404.

Permissions - directories 755, files 644, and the two writable trees 775:

    find . -type d -exec chmod 755 {} \;
    find . -type f -exec chmod 644 {} \;
    chmod -R 775 storage bootstrap/cache

The `.env` file must not be world readable:

    chmod 600 .env

---

## 8. Cache the configuration

    php artisan optimize

This caches config, routes, views and events, which is both faster and safer:
nothing that changes on disk at runtime can be interpreted differently.

Every time you edit `.env` or deploy new code, run `php artisan optimize` again,
otherwise the old configuration stays cached.

---

## 9. Scheduled jobs and mail

cPanel > Cron Jobs, add:

    * * * * * cd /home/USER/hocan && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1

If `QUEUE_CONNECTION=database` (the default), also start a worker. On shared
hosting the practical option is a cron every five minutes:

    */5 * * * * cd /home/USER/hocan && /usr/local/bin/php artisan queue:work --stop-when-empty >> /dev/null 2>&1

Set the mail account in cPanel > Email Accounts (`no-reply@hocan.org`) and put
its SMTP password in `.env`. Send a test through the contact form.

---

## 10. HTTPS

1. cPanel > SSL/TLS Status > Run AutoSSL.
2. Confirm `https://hocan.org` loads with a padlock and no warnings.
3. The application redirects plain HTTP to HTTPS on its own in production
   (`App\Http\Middleware\ForceHttps`), and sends HSTS once on HTTPS.

Verify after the redirect is live:

    curl -I https://hocan.org | grep -i strict-transport-security

---

## 11. Create the administrator

    php artisan hocan:make-admin you@hocan.org --name="Your Name"

The command prints a generated password. Then:

1. Sign in at `https://hocan.org/manage-h0can-2026`.
2. Profile (bottom left) > change the password to something long that you do
   not use anywhere else.
3. Delete the setup file if it exists:

       rm -f storage/app/admin-initial-password.txt

4. Add a separate account for every person who needs access. Do not share one
   login. When someone leaves, remove the administrator flag from their account
   in the panel; do not leave a dormant admin.

---

## 12. Payment gateways

Paystack: paste the live public and secret keys into `.env`.

M-Pesa Daraja:

- `MPESA_ENV=production`
- production shortcode, passkey, consumer key and secret
- `MPESA_CALLBACK_URL=https://hocan.org/mpesa/callback`
- `MPESA_CALLBACK_SECRET=` a long random string, for example from
  `openssl rand -hex 32`

Register the callback URL with Safaricom including the token:

    https://hocan.org/mpesa/callback?token=THE_SAME_SECRET

Without that secret the callback endpoint refuses every request, which is the
correct behaviour: it stops someone marking donations as paid.

Run `php artisan optimize` after changing any of these.

---

## 13. Run the go-live check

    php artisan hocan:production-check

It fails loudly on anything that would expose the site - debug mode left on,
HTTPS missing from `APP_URL`, insecure or unencrypted session cookies, a missing
storage link, unwritable directories, the setup password file still present, no
administrator account, M-Pesa configured without a callback secret. Fix
everything it reports before handing the address to anyone.

---

## 14. What the code already protects against

These are in the application, verified by tests, and need no server work:

- SQL injection: every query goes through Eloquent or the query builder with
  bound parameters.
- XSS: Blade escapes output. The two places that print administrator HTML
  (news bodies, page text, programme bodies) pass through an allowlist
  sanitiser, so script tags, event handlers and `javascript:` links are dropped
  before storage.
- CSRF: tokens on every form; the two payment callbacks are signature or
  secret checked instead.
- Mass assignment: explicit `$fillable` lists; `is_admin` cannot be set from a
  request.
- Broken access control: the panel is gated on the administrator flag, ordinary
  accounts get 403, unpublished news and programmes return 404.
- Payment forgery: Paystack signatures are compared with `hash_equals` and the
  paid amount is checked; M-Pesa callbacks require the shared secret and/or
  allowlisted IPs, and are idempotent.
- Rate limiting on contact, donation and webhook endpoints.
- Security headers: CSP, nosniff, frame options, referrer and permissions
  policy, HSTS on HTTPS.
- Session cookies: secure and encrypted in production, `SameSite=Lax`.
- Uploads: images only, stored outside the public root, and the web server is
  told never to execute anything under `/storage`.

---

## 15. After go-live

Weekly:

- cPanel > Backup: confirm the account backup ran, and keep an off-host copy.
- Read `storage/logs/laravel-*.log` for errors you did not see.
- `composer audit` and `composer update --dry-run` to see security advisories.

Before each deployment:

    php artisan down --secret="a-long-random-string"
    # deploy code, then
    php artisan migrate --force
    php artisan optimize
    php artisan up

The secret URL lets you test the new version while visitors still see the
maintenance page: `https://hocan.org/a-long-random-string`.

---

## 16. If something breaks

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| 500 on every page | `.env` missing or `APP_KEY` empty | create `.env`, `php artisan key:generate` |
| Blank page, no error | `APP_DEBUG=false` hiding it | read `storage/logs/laravel.log` |
| 404 on every page except home | document root not pointing at `public`, or `.htaccess` missing | recheck step 4 |
| Uploaded images 404 | `public/storage` missing | `php artisan storage:link` |
| "No application encryption key" | key generated but config cached | `php artisan optimize` |
| Changes to `.env` ignored | cached config | `php artisan optimize` |
| Permission denied writing cache | wrong ownership after upload | `chmod -R 775 storage bootstrap/cache` |
| 419 on forms | session cookie rejected | check `APP_URL` is https and `SESSION_DOMAIN=null` |
| Admin login loops back | session not persisting | confirm `SESSION_SECURE_COOKIE=true` and the site is on HTTPS |
