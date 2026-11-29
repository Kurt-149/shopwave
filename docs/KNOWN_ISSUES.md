# Known issues

Found during the restructure. These are not fixed yet. The restructure does not change behavior, so these stay until someone fixes them in a separate change.

## Not yet tested

- **Runtime smoke test pending.** Needs `shopwave_db` imported and a local `.env`. Pages that start a session will fail without the database. Test: homepage, shop, product page, cart, checkout, login, admin dashboard.

## Broken routes

- **Order and category routes.** `router.php` sets `$params['slug']`, but `public/order-success.php` reads `order` and `public/shop.php` reads `category` and `category_slug`. The fix is in the router or the pages. Not changed here.
- **404 page.** `router.php` required `public/404.php`, which did not exist. Added in this change.

## Missing files that are referenced

- `assets/css/admin/admin-table-scroll.css`: used by five admin pages. Not in the repo.
- `assets/css/pages/loginPage.css`: used by `authentication/change-password.php` and `reset-password.php`. Not in the repo. `reset-password.php` is a retire candidate.
- `assets/img/hero/women-image.jpg`: used by `index.php` (four places). The file is not in the repo. `assets/img/women-image.jpg` exists, but changing the path is a fix, so it is not done here.
- `images/default-avatar.png` and `images/placeholder.jpg`: used by `public/me-page.php`, `backend/helpers.php` and `core/security.php`. Not in the repo.

## Images

- Product and category images stay in `images/`. The database stores `/images/products/...` paths. Moving them needs a database update first.
- `backend/update-profile.php` writes profile pictures to `images/profiles/`. That folder is created at runtime and is not in the repo.

## Security and logic

- `backend/process-order.php` deletes all of the user's cart, not only the ordered rows.
- Prices are read from the session in checkout, not from the database.
- `backend/submit-review.php` hard-codes new reviews as `approved`. It should be `pending`.
- Unescaped output in `assets/js/pages/review.js` (about lines 48 and 411-417) and `assets/js/admin/product-variants.js` (about line 57). `assets/js/pages/product-details.js` has unescaped colour names (about line 341).
- `sendVerificationEmail()` is never called, and the verify link points to a missing page.
- Nothing writes to the `password_resets` table now.
- `authentication/login-page.php` has two hidden `csrf_token` inputs. They hold the same value, so it is harmless, but one should go.

## Duplicates to compare before merging

- `assets/css/admin/admin.css` and `adminCss.css`.
- `assets/js/admin/admin.js` and `adminJs.js`.
- `assets/js/submit.js` and `assets/js/pages/submit.js`.
- `assets/js/move.js`: overlaps with `assets/js/pages/`.
- `assets/css/pages/me-page.css` and `me-page-v2.css`.

## Personal file in the repo

- `img/RESIGNATION LETTER.pdf` is a personal document. It is still in the repo and in git history. Keep a private copy outside the repo, then remove it from the repo and history.

## Architecture doc

- The architecture doc lists `design/web-design/signUp.css`, `loginPage.css`, `admin-table-scroll.css` and 41 design files. This branch has 40 design files and does not have the first three. The doc was written from an older copy and should be checked against this branch.
