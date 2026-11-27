# HOCAN Engineering Audit

Living record of the work done on the HOCAN Laravel site. Update this file at
the end of every working session: what changed, what was verified, what is
still open.

Project: `C:\laravel\hocan` (Laravel 11.57.1, PHP 8.5.4)
Legacy reference: `C:\Users\Dell\HOCAN_WordPress_Backup` plus
`C:\Users\Dell\Downloads\HOCAN OLD DATABASE\hocanorg_wp_bttyy.sql` (prefix `4dlEQ_`)
Local URL: http://127.0.0.1:8123

---

## 1. Session log

### 2026-11-24 - first working session

Baseline: the project could not run at all on this machine.

- `vendor/autoload.php` did not exist (a composer install had been interrupted)
- no `.env`, no application key, no database
- `storage/framework/*`, `storage/logs`, `bootstrap/cache` had no directories
  (their `.gitignore` files were deleted in the working tree)
- `composer` on PATH pointed at a missing `composer.phar`

### 2026-11-26 - fixes 1 to 5

Implemented the first batch of repairs and a security hardening pass. Details
below.

---

## 2. Findings and status

Severity: Critical = money or data loss, High = broken feature or access
control, Medium = hardening, Low = hygiene.

| # | Finding | Severity | Status |
|---|---------|----------|--------|
| 1 | Filament News pages declared `...\News\NewsResource\Pages` but lived in `...\News\Pages`, so the classes could not be autoloaded; `NewsResource::getPages()` threw "Class not found" | Critical | Fixed |
| 2 | `/run-migrate` public route ran `migrate --force` for anyone | Critical | Fixed (route removed) |
| 3 | `/fix-composer` public route cleared and rebuilt caches | High | Fixed (route removed) |
| 4 | `Donation::$fillable` omitted `reference` and `payment_method`, so both gateway inserts violated NOT NULL. Every M-Pesa and Paystack payment would fail with a 500 | Critical | Fixed |
| 5 | Paystack webhook and `MpesaController::status()` wrote/read a `mpesa_receipt` column that does not exist | High | Fixed (uses `provider_reference`) |
| 6 | `User::canAccessPanel()` returned `true` for every account, and there was no admin flag | High | Fixed (`is_admin` column + gate) |
| 7 | No admin account existed, so the panel was unreachable | High | Fixed (`php artisan hocan:make-admin`) |
| 8 | M-Pesa callback accepted any POST claiming a known `CheckoutRequestID`, so a forged callback could mark a donation paid | Critical | Fixed (shared secret and/or IP allowlist required) |
| 9 | Paystack webhook compared signatures with `!==` instead of a timing-safe compare, and trusted the amount blindly | High | Fixed (hash_equals + amount check) |
| 10 | Donation form had no server-side persistence at all (validated and thanked the donor) | High | Fixed (records a pending pledge) |
| 11 | Contact form had no error handling, so an SMTP failure returned a 500 | Medium | Fixed (caught, logged, graceful message) |
| 12 | No security headers (CSP, nosniff, frame options, referrer policy) | Medium | Fixed (`SecurityHeaders` middleware) |
| 13 | No rate limiting on the contact and donation forms | Medium | Fixed (throttle 5/min) |
| 14 | `.env.example` had no M-Pesa or Paystack keys, so a new install could not be configured | Low | Fixed |
| 15 | Contact recipient address hardcoded in the controller | Low | Fixed (`config('hocan.contact.email')`) |
| 16 | Zero automated tests | High | Fixed - 6 feature test files |
| 17 | CSP still needs `'unsafe-inline'` for scripts and styles because the Blade templates use inline JS | Medium | Open - needs a nonce migration |
| 18 | WordPress content not yet migrated (23 pages, 8 posts, 65 attachments) | High | Open |
| 19 | No HTTPS/domain/deployment configuration for production | High | Open - blocked on hosting details |
| 20 | Payment gateways are wired but unconfigured (no Daraja or Paystack credentials) | High | Open - blocked on credentials |
| 21 | `NewsController::show()` ignored `published_at`, so an unpublished or future-dated article was readable by anyone who guessed its slug | High | Fixed |
| 22 | Home page hero was built for Swiper loaded from a CDN: the CSP blocks that CDN, nothing initialised the slider, and the global `section` padding pushed the photo off screen, so all six slides stacked down the page | High | Fixed |
| 23 | This machine runs PHP 8.5; Laravel 11 supports 8.2 to 8.4 and emits deprecation notices under 8.5 (PDO::MYSQL_ATTR_SSL_CA). Production should use PHP 8.3 or 8.4, or the app should move to Laravel 12 | Medium | Open - deployment decision |
| 24 | The news table had no row actions, so an administrator could not open, edit or delete an article from the list; there was no way to see donations at all, and the panel still carried Filament's default amber branding | High | Fixed |
| 25 | No responsive rules existed: card grids, split sections, the footer and the header never reflowed, so on a phone the document was wider than the screen and content looked cut off | High | Fixed |
| 26 | Programme pages were hard coded in `config/hocan.php`, so changing a heading, background image, body or activity list needed a developer | High | Fixed |
| 27 | About, Contact and Donation page wording and the home page section headings were fixed in the Blade templates | Medium | Fixed |
| 28 | Nothing prepared the application for production hosting: no HTTPS enforcement behind a proxy, no environment template, no cPanel runbook, and no way to verify a server was safe before going live | High | Fixed |

---

## 3. Fixes applied

### Filament namespace (finding 1)

Three files now declare `App\Filament\Resources\News\Pages`, matching their
directory. `NewsResource` imports `App\Filament\Resources\News\Pages`.

Files: `app/Filament/Resources/News/Pages/{ListNews,CreateNews,EditNews}.php`,
`app/Filament/Resources/News/NewsResource.php`.

### Debug routes (findings 2, 3)

`routes/web.php` no longer defines `/run-migrate` or `/fix-composer`. The
`Artisan` import they needed is gone too.

### Donations (findings 4, 5, 10)

- `app/Models/Donation.php` rewritten: full `$fillable`, `amount`/`paid_at`
  casts, status and method constants, `newReference()`, `markCompleted()`,
  `markFailed()`, and a `creating` hook that always issues a reference.
- `app/Http/Controllers/DonationController.php` added: validates the public
  form, records a `pending` pledge, returns the reference to the donor. It
  never marks anything paid.
- `PaystackController` and `MpesaController` rewritten to use the model
  correctly, catch gateway exceptions, and write `provider_reference`.
- `mpesa_receipt` is gone from the codebase; `provider_reference` is the single
  column for gateway receipts.

### Gateway authentication (findings 8, 9)

- Paystack webhook: HMAC-SHA512 verified with `hash_equals` against
  `services.paystack.secret_key`; refuses everything when no key is configured;
  compares the paid amount against the expected amount before completing.
- M-Pesa callback: refuses the request unless `MPESA_CALLBACK_SECRET` (sent as
  `?token=`) and/or `MPESA_CALLBACK_IPS` is configured and matches. An
  unconfigured callback returns 403 rather than silently trusting.
  Configure the Daraja callback URL as
  `https://<domain>/mpesa/callback?token=<secret>`.

### Home page hero slideshow (finding 22)

The hero markup was written for Swiper from jsDelivr, but the site's CSP
(`script-src 'self' 'unsafe-inline' https://js.paystack.co`) blocks that host,
the Swiper script was never loaded, and the inline `new Swiper(...)` call threw.
Nothing gave the slides a position, so all six sat one under the other and the
global `section { padding: 58px 0 }` rule left a white band above the photo.

Replaced with a self-contained slider, no third party:

- `public/css/filament/filament/welcome.css` - the hero now has
  `padding: 0`, a height of `calc(100vh - var(--hero-offset, 124px))` so it fits
  the viewport exactly, absolutely positioned slides that cross-fade, styled
  pagination bars and round arrow buttons. The CDN stylesheet link is gone.
- `public/js/hocan-hero.js` - rotates the slides every 7 seconds, adds
  `is-active` and `swiper-slide-active` (the CSS animations key off the second
  one), builds the dots, wires the arrows and arrow keys, pauses on hover,
  focus and in a background tab, and does nothing when the visitor prefers
  reduced motion.
- `resources/views/welcome.blade.php` - the CDN script, the broken
  `new Swiper(...)` block and the CDN stylesheet are removed; the arrows are
  `<button>` elements with labels.

Verified with headless Chrome screenshots at 1440x900: the photo starts directly
under the navigation, fills the viewport, six dots and both arrows are visible,
and a second capture after 9 seconds shows slide 2 ("Every child deserves
safety, learning, and hope.") with the second dot active.

Hero photographs were also compressed: 13 MB down to 1.4 MB (resized to 1920px
wide, quality 3 in ffmpeg) with the originals kept in
`C:\laravel\backups\hocan-hero-originals`.

### Editable page wording (finding 27)

Every remaining headline and paragraph on the About, Contact and Donation pages,
and the four section headings on the home page, was typed into a Blade
template.

- Migration `2026_11_26_130000_create_content_blocks` and model
  `app/Models/ContentBlock.php`: key, value, label, group, type and order.
- `app/Support/Content.php` with `content()` and `rich_content()` helpers, both
  loaded from `AppServiceProvider::register()` so they exist even before the
  autoloader is rebuilt. The whole table is read once and cached, and the model
  clears that cache whenever a block changes.
- Every template passes the wording it used to hard code as the default
  argument, so an empty table renders the site exactly as before and a missing
  key can never blank a paragraph.
- `database/seeders/ContentBlockSeeder.php` seeds 33 blocks across Home, About,
  Contact and Donation with the current wording and readable labels.
- `app/Filament/Resources/ContentBlockResource.php`: "Page text" in the panel,
  grouped and filterable by page. Create and delete are disabled on purpose -
  keys are defined in code, so an administrator edits wording and can never
  invent a key no template reads. Rich-text blocks use the same sanitiser as
  news and programmes.

Verified: 8 tests covering fallback wording on an empty database, an edited
block appearing on the public page, home page headings, sanitisation of rich
text, the panel edit flow, and both the allowed and refused access cases.

### Production readiness (finding 28)

- `app/Http/Middleware/ForceHttps.php` redirects plain HTTP to HTTPS in
  production, exempting the payment callbacks because M-Pesa will not follow a
  redirect and a 301 there would silently lose payments.
- `bootstrap/app.php` trusts the forwarded headers cPanel and LiteSpeed set;
  without that the application cannot tell an HTTPS request from an HTTP one,
  so secure cookies and the redirect both misbehave.
- `AppServiceProvider` forces the URL scheme only when `APP_URL` is already
  HTTPS, instead of for every non-local environment.
- `ADMIN_PATH` moves the panel off the guessable `/admin` address without a
  code change.
- `php artisan hocan:production-check` inspects the live server and fails
  loudly on debug mode left on, a missing key, an HTTP `APP_URL`, insecure or
  unencrypted session cookies, an unreachable database, a missing storage link,
  unwritable directories, a leftover setup password file, no administrator
  account, and M-Pesa configured without a callback secret.
- `.env.production.example` documents every production value, and `.htaccess`
  files refuse `.env`, `vendor/`, `app/` and friends, block execution of
  anything under `/storage`, add fallback security headers, caching and
  compression.
- `HOCAN_CPANEL_DEPLOYMENT.md` is the full cPanel runbook: PHP version and
  extensions, database, document root, `.env`, migrations, storage link,
  permissions, caching, cron, HTTPS, administrator creation, gateway keys, the
  go-live check, what the code already defends against, maintenance, and a
  troubleshooting table.

Verified: 60 tests, 159 assertions passing, including the HTTPS redirect, the
callback exemption, the local-environment exemption, and the production check
failing and passing in the right circumstances.

### Mobile and tablet layout (finding 25)

Neither stylesheet had rules that reflowed anything: `.card-grid` stayed at
three columns, `.split` at two, the footer at four, and the header kept a
275px minimum on the brand. On a 390px phone that made the document wider than
the screen, which is why every page looked cut off rather than merely small.
`welcome.css` also duplicated the header, navigation and footer rules, and
because it loads after `site.css` it silently overrode them, so the responsive
work had to be done in both places.

- `public/css/filament/filament/site.css` - a responsive layer at 1024, 980,
  900, 720, 560 and 520px: grids collapse to two and then one column, the
  footer stacks, news items and split sections become single column, the
  header keeps the hamburger, brand and Donate button on one row, form inputs
  are 16px so iOS does not zoom, and buttons go full width inside `<main>`.
  `overflow-x: clip`, `max-width: 100%` on media and `overflow-wrap` on text
  act as guards.
- `public/css/filament/filament/welcome.css` - the duplicated header,
  navigation and footer blocks plus a second copy of the 980px media query were
  deleted (backup at `C:\laravel\backups\welcome.css.bak`), so `site.css` is
  the single owner of the site chrome. A home-specific layer then collapses
  the hero panel, programme grid, news grid, photo stack, donate box and
  section headings.
- `public/css/filament/filament/site.css` - the page hero no longer hotlinks a
  photograph from Unsplash; it uses a local image, removing a third-party
  dependency from every inner page.

Verified in Chrome with true device emulation (not just a narrow window, which
only crops the render): at 390x844, 768x1024 and 1280x900 every page reports
`scrollWidth` equal to the viewport and no element crossing the right edge,
except the hero's deliberately zoomed background. The mobile menu opens with
Home, About, Projects, News and Contact on one row, and the Donate button stays
beside the brand.

### Editable programme pages (finding 26)

The six programmes - and a seventh, Peacebuilding, that lived under a separate
config key - were an array in `config/hocan.php`. Nothing about them could be
changed without editing PHP.

- Migration `2026_11_26_120000_create_projects_table` and model
  `app/Models/Project.php`: title, slug, summary, rich body, activity list,
  background image, optional heading override, position and a published flag.
- `app/Support/HtmlSanitiser.php`: an allowlist sanitiser built on DOMDocument.
  Script, style, iframe, form and similar elements are dropped with their
  contents, unlisted attributes are removed, `href` and `src` are limited to
  http, https, mailto, tel and relative paths, and `target="_blank"` links get
  `rel="noopener noreferrer"`. It runs in a model mutator, so unsafe HTML
  cannot reach the database even if a request bypasses the form.
- `app/Http/Controllers/ProjectController.php` plus named routes
  (`projects.index`, `projects.show`), with unpublished programmes returning
  404 and hidden from the list.
- `resources/views/pages/projects.blade.php` and `project-show.blade.php`: cards
  show the uploaded image when there is one, the detail page paints the
  uploaded photograph behind the purple gradient as its top band, and the body
  prints as sanitised HTML inside a `.prose` wrapper with its own typography.
- `app/Filament/Resources/ProjectResource.php`: sections for the heading and
  background image, the body and activity list, and publishing. Rows can be
  dragged to reorder, the published state toggles from the table, and each row
  has View on site, Edit and Delete.
- `database/seeders/ProjectSeeder.php` moved the config entries into the table
  with their original slugs, so every existing link still resolves. Seven
  records were created: child-protection-program, parenting-education-community-outreach,
  women-empowerment-program, education-support-for-sgbv-vac-victims,
  sgbv-vac-awareness-prevention, refugee-migrant-support and peacebuilding.
- `app/Providers/AppServiceProvider.php`: the Projects menu is a cached view
  composer, invalidated by the Project model whenever a record changes, and
  HTTPS is now forced only when `APP_URL` is already HTTPS instead of in every
  non-local environment.

Verified: 46 tests, 132 assertions passing. New coverage proves published
programmes list and open by their old slug, unpublished ones 404 and stay out
of the menu, ordering follows the position field, an administrator can create,
edit and delete a programme from the panel and see it on the site, and script
tags, `onerror` and `javascript:` links are stripped whether they arrive
through the panel or straight into the model.

### Admin content management (finding 24)

The news resource could list articles but its table had no row actions, so an
administrator had no button to open, edit or delete anything from the list.
Donations existed only in the database, with no screen at all. The panel also
still used Filament's default amber and dark theme.

- `app/Filament/Resources/News/NewsResource.php` - record actions: View on site
  (opens the live article), Edit, Delete, plus a bulk delete on the toolbar.
- `app/Filament/Resources/DonationResource.php` and
  `DonationResource/Pages/ListDonations.php` - new read-only donations list
  with reference, amount, status badge, method, phone, gateway reference, paid
  and pledged dates, filterable by status and method. `canCreate()` is false
  and there are no edit or delete actions, because pledges are financial
  records.
- `app/Providers/Filament/AdminPanelProvider.php` - HOCAN crest as the brand
  logo, the site favicon, light theme by default, and a purple palette built
  around #6036a6, the colour used across the public site. Filament's info
  widget is removed so framework versions are not displayed.
- `public/storage` symlink created with `php artisan storage:link`; without it
  uploaded news images return 404.
- `HOCAN_ADMIN_GUIDE.md` - how to sign in, publish or unpublish an article,
  change the password and add another administrator.

Verified by `NewsAdminTest` and `DonationAdminTest`: an administrator opens the
news list, publishes an article that then appears on /news and at its own
address, edits it, and deletes it; a pledge record is listed with its
reference; an ordinary account gets 403 on /admin/donations.

### Admin access (findings 6, 7)

- Migration `2026_11_24_120000_add_is_admin_to_users_table` adds
  `is_admin` (boolean, default false).
- `User` casts `is_admin` to bool and `canAccessPanel()` returns it.
  `is_admin` is deliberately NOT mass assignable, so request input cannot
  grant admin rights.
- `php artisan hocan:make-admin {email} [--name=] [--password=]` creates or
  promotes an administrator.

### Forms and headers (findings 11, 12, 13, 15)

- `ContactController` reads `config('hocan.contact.email')`, catches mail
  failures, logs them and tells the donor/visitor what to do next.
- `app/Http/Middleware/SecurityHeaders.php` sets `X-Content-Type-Options`,
  `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`,
  `X-Permitted-Cross-Domain-Policies`, CSP, and HSTS only on HTTPS. Registered
  for the `web` group in `bootstrap/app.php`.
- `throttle:5,1` on `POST /contact` and `POST /donations/donation-form`
  (the gateway endpoints already had `throttle:6,1`).

### Configuration (finding 14)

`.env.example` documents `HOCAN_CONTACT_EMAIL`, `PAYSTACK_*`, `MPESA_*` and the
new `MPESA_CALLBACK_SECRET` / `MPESA_CALLBACK_IPS`.

---

## 4. Verification evidence

Commands were run against the local server on http://127.0.0.1:8123.

```
GET  /                       200
GET  /about                  200
GET  /news                   200   (8 seeded articles)
GET  /news/<slug>            200
GET  /projects/<slug>        200   (legacy WordPress slugs resolve)
GET  /contact                200
GET  /donations/donation-form 200
GET  /news/does-not-exist    404
GET  /run-migrate            404   (removed)
GET  /fix-composer           404   (removed)
GET  /admin/login            200
GET  /admin                  302   (guest redirected to login)
```

Security headers observed on `/`:

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=()
Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self';
  frame-ancestors 'self'; img-src 'self' data: https:; font-src 'self' data:;
  style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline' https://js.paystack.co;
  connect-src 'self' https:; object-src 'none'
```

Donation end-to-end (CSRF token taken from the live form):

```
POST /donations/donation-form   302 (redirect back with status)
row: HOCAN-20261126-V8CKMTV6 | Live Test Donor | 1500 | mpesa | pending
```

Class loading after the namespace fix:

```
App\Filament\Resources\News\Pages\ListNews     OK
App\Filament\Resources\News\Pages\CreateNews   OK
App\Filament\Resources\News\Pages\EditNews     OK
```

Automated tests: see section 5.

---

## 5. Automated tests

`tests/Feature`:

- `PublicSiteTest` - pages, project slugs, news publishing rules, debug routes gone
- `ContactFormTest` - mail sent, validation errors, SMTP failure handled
- `DonationTest` - pledge recorded pending, method inference, minimum amount
- `AdminAccessTest` - guests redirected, normal users forbidden, admins allowed,
  `is_admin` not mass assignable
- `WebhookSecurityTest` - Paystack bad signature refused, valid signature
  completes, M-Pesa refused without verification, completes with the secret,
  wrong secret refused
- `SecurityHeadersTest` - headers present, HSTS only over HTTPS

Run them with:

```
php vendor/bin/phpunit
```

Result of the first full run (2026-11-26):

```
Tests: 26, Assertions: 63, Deprecations: 4
OK, but there were issues!
```

No failures and no errors. The four deprecations come from vendor packages
under PHP 8.5, not from application code.

Two defects were found by the tests themselves and fixed:

- `NewsController::show()` returned unpublished articles; it now filters on
  `published_at`.
- `AdminAccessTest` proved `is_admin` cannot be mass assigned from request
  input.

Note on running the suite: the dev dependencies are now fully installed, so
`php artisan test` or `php vendor/bin/phpunit` work directly. An earlier run
used the PHPUnit 10.5 phar with a temporary bootstrap while composer was still
working through GitHub's rate limits; that workaround is no longer needed and
is not in the repository.

Composer finished by installing the versions pinned in `composer.lock`, which
put the framework at v11.57.2 rather than the 11.57.1 that had been half
installed before. The site and the suite were re-verified after that change.

---

## 6. Environment notes (tooling, not application)

- `composer` on PATH is broken; use
  `php C:/ProgramData/ComposerSetup/bin/composer.phar`.
- GitHub zipball downloads fail with "Could not authenticate against
  github.com" (anonymous rate limit), so installs must use
  `--prefer-source`. That makes a full install take tens of minutes.
- Composer needs a real terminal; under a pipe it aborts with
  "stdin is not a tty". Run it through a pty.
- The cached git mirror for `laravel/framework` was corrupt and was deleted;
  composer re-cloned it.
- Local database is SQLite at `database/database.sqlite`.
- Admin credentials for the local install are in
  `storage/app/admin-initial-password.txt` - change the password and delete
  that file before go-live.

---

## 7. Production deployment checklist

Not yet done - needs hosting details from the organisation.

Application:

- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] `APP_URL=https://hocan.org`, `APP_KEY` generated on the server
- [ ] `.env` never committed; secrets stored in the host's environment
- [ ] `php artisan config:cache route:cache view:cache`
- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] `npm ci && npm run build` (Vite assets are committed now; rebuild anyway)
- [ ] storage and bootstrap/cache writable by the web user only

Payments:

- [ ] Paystack live keys and callback URL set
- [ ] Daraja production shortcode, passkey, consumer key/secret set
- [ ] `MPESA_CALLBACK_SECRET` set and embedded in the Daraja callback URL
- [ ] Paystack webhook URL registered in the dashboard
- [ ] A real KES 10 sandbox transaction completed and confirmed in the database

Content:

- [ ] Legacy pages from the WordPress dump migrated and reviewed
- [ ] Uploads from `HOCAN_WordPress_Backup/uploads` moved to `public/storage`
- [ ] Legacy URLs redirected to their Laravel equivalents
- [ ] Contact address and phone numbers confirmed by the Director

Operations:

- [ ] HTTPS with a valid certificate, HTTP redirected to HTTPS
- [ ] Database backups scheduled and one restore rehearsed
- [ ] Log rotation; `storage/logs` not web readable
- [ ] Uptime and error monitoring configured
- [ ] Admin password rotated, first admin account audited
- [ ] Rollback plan: git tag + database dump taken before first deploy

---

## 8. Next steps, in order

1. Finish the legacy content migration from the SQL dump (23 pages, 8 posts).
2. Replace inline Blade JS with external files, then drop `'unsafe-inline'`
   from the CSP.
3. Confirm gateway credentials and run a sandbox transaction end to end.
4. Add a Donation resource to the Filament panel so staff can see pledges.
5. Set up the production host, then work through section 7.
