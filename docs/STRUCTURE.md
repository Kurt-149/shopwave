# ShopWave structure (current)

This is the layout on `mini-main` after the cleanup pass. It is not the full target. The full target (app outside the web root, controllers and services) is in the architecture doc, and the scope is still open.

## Folders

| Path | What is in it |
|---|---|
| `index.php` | Homepage. |
| `router.php` | Dev router for `php -S`. Routes clean URLs to pages in `public/`. Removed when routes exist. |
| `env.php` | Loads `.env`. |
| `contact.php` | Empty placeholder page. |
| `.htaccess` | HTTPS redirect, security headers, and blocks on private folders and sensitive files. |
| `core/` | Plumbing: bootstrap (`init.php`), session handler, CSRF and login checks (`security.php`), URL helpers, `format.php` (display helpers such as `timeAgo()`), error handler, email, config. Not reachable by URL. |
| `includes/` | Header partials for the pages. Not reachable by URL. |
| `backend/` | JSON endpoints called by the pages (`/backend/*.php`), plus page-data loaders: `details-backend.php` and `shop-backend.php`. |
| `authentication/` | Login, sign-up, forgot and change password pages, and their form handlers. `database.php` holds the database connection and login checks. |
| `public/` | Customer pages: shop, product, cart, checkout, profile, order success, 404. |
| `admin/` | Admin pages: dashboard, products (`add-product.php`, `edit-product.php`), orders, users, reviews, analytics, settings. |
| `scripts/` | Command-line tools only. `generate-slugs.php` fills in product slugs. |
| `assets/css/` | Stylesheets: `admin/`, `pages/`, and shared files at the top. |
| `assets/js/` | Scripts: `admin/`, `pages/`, and shared files at the top. |
| `assets/img/` | Icons, stock photos, and `hero/` homepage banners. |
| `images/products/`, `images/categories/` | Product and category images. Still here: the database stores these paths, so they move only with a database update. |
| `docs/` | This file and `KNOWN_ISSUES.md`. |

## Blocked by URL

`.htaccess` returns 403 for: `core/`, `includes/`, `storage/`, `backups/`, `sessions/`, `debug.php`, dotfiles such as `.env`, and `*.sql`, `*.log`.

`core/file-protection.php` also blocks direct requests to `authentication/database.php`, which `.htaccess` does not cover.
