# ShopWave structure (current)

This describes the layout after the minimal moves. It is not the full target. The full target is in the architecture doc, and the scope is still open.

## Folders

| Path | What is in it |
|---|---|
| `index.php` | Homepage. |
| `router.php` | Dev router for `php -S`. Routes clean URLs to pages in `public/`. Removed when routes exist. |
| `env.php` | Loads `.env`. |
| `.htaccess` | HTTPS redirect, security headers, and blocks on private folders and sensitive files. |
| `contact.php` | Empty placeholder page. |
| `core/` | Plumbing: init, session handler, security, URL helpers, error handler. Not reachable by URL. |
| `includes/` | Shared header partials. Not reachable by URL. |
| `backend/` | JSON endpoints called by the pages (`/backend/*.php`). |
| `authentication/` | Login, sign-up, password pages and their processing scripts. |
| `public/` | Customer pages: shop, product, cart, checkout, profile, order success, 404. |
| `admin/` | Admin pages. |
| `stubs/` | Two stub files (`apcu.php.php`, `database.php.php`). Not in the plan. Decide whether to keep them. |
| `assets/css/` | Stylesheets. `admin/` and `pages/` hold the per-area files. |
| `assets/js/` | Scripts. `admin/` and `pages/` hold the per-area files. |
| `assets/img/` | Icons and stock images. `hero/` holds the homepage banners. |
| `images/products/`, `images/categories/` | Uploaded product and category images. Still here: the database stores these paths, so they move only with a database update. |
| `img/` | Only `RESIGNATION LETTER.pdf` is left. See `KNOWN_ISSUES.md`. |
| `docs/` | This file and `KNOWN_ISSUES.md`. |

## Blocked by URL

`.htaccess` returns 403 for: `core/`, `includes/`, `storage/`, `stubs/`, `backups/`, `sessions/`, `debug.php`, dotfiles such as `.env`, and `*.sql`, `*.log`.

## Where the paths are used

- Stylesheets and scripts: `asset('assets/...')` in pages, or `$root . '/assets/...'` in admin pages.
- Icons: `assets/img/*.png`.
- Homepage banners: `assets/img/hero/*.jpg`.
- Product and category images: still `images/products/` and `images/categories/`.
