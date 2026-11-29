# Known issues

Found during the restructure. The cleanup passes do not change behavior, so these stay until someone fixes them in a separate change.

## Not yet tested

- **Runtime smoke test pending.** The cleanup passes changed PHP files and function locations, and the new slug script has not run against a database. Needs `shopwave_db` imported and a local `.env`. Test: homepage, shop, product page, cart, checkout, login, admin dashboard, the admin add and edit product pages, and `php scripts/generate-slugs.php`.

## Broken routes

- **Order and category routes.** `router.php` sets `$params['slug']`, but `public/order-success.php` reads `order` and `public/shop.php` reads `category` and `category_slug`.

## Missing files that are referenced

- `assets/css/admin/admin-table-scroll.css`: used by five admin pages. Not in the repo.
- `assets/css/pages/loginPage.css`: used by `authentication/change-password.php`. Not in the repo.
- `assets/img/hero/women-image.jpg`: used by `index.php` (four places). The file is in `assets/img/`, not in `hero/`.
- `images/default-avatar.png` and `images/placeholder.jpg`: used by `public/me-page.php`, `backend/helpers.php` and `core/security.php`. Not in the repo.
- `backend/get-product-details.php`: was called only by `assets/js/pages/product.js`, which was removed.

## Images

- Product and category images stay in `images/`. The database stores `/images/products/...` paths. Moving them needs a database update first.
- `backend/update-profile.php` writes profile pictures to `images/profiles/`. That folder is created at runtime and is not in the repo.

## Security and logic

- `backend/process-order.php` deletes all of the user's cart, not only the ordered rows.
- Checkout reads prices from the session, not from the database.
- `backend/submit-review.php` hard-codes new reviews as `approved`. It should be `pending`.
- Unescaped output in `assets/js/pages/review.js` (about lines 48 and 411-417) and `assets/js/admin/product-variants.js` (about line 57). `assets/js/pages/product-details.js` has unescaped colour names (about line 341).
- `sendVerificationEmail()` is never called, and the verify link points to a missing page.
- `authentication/login-page.php` has two hidden `csrf_token` inputs. They hold the same value, so it is harmless, but one should go.
- `admin/` has `getPaginationUrl()` in both `orders.php` and `products.php`. The two versions are different, so they need a check before merging.

## Duplicates to compare before merging

- `assets/css/admin/admin.css` and `adminCss.css`: loaded by different admin pages.
- `assets/js/admin/admin.js` and `adminJs.js`: loaded by different admin pages; about 150 lines differ.
- `assets/css/pages/me-page.css` and `me-page-v2.css`: both loaded by the me page.
- Password toggle functions (`handlePasswordInput`, `togglePasswordVisibility`) are copied into three auth pages.

## Personal file

- `img/RESIGNATION LETTER.pdf` was removed from the working tree. It is still in git history. Keep a private copy, and decide whether to rewrite history (which needs a force push).

## Architecture doc

- The architecture doc lists `design/web-design/signUp.css`, `loginPage.css`, `admin-table-scroll.css` and 41 design files. This branch has 40 design files and does not have the first three.
