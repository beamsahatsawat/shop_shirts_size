# shop_shirts_size

A small PHP-based e-commerce site (shirt store) intended to run under a local Apache/PHP stack (the project was developed with AppServ in Windows).

## Requirements

- PHP 7.0+ (or compatible)
- MySQL / MariaDB
- Apache (or any web server that serves PHP)

## Quick install

1. Place the project folder in your web root (example: `C:\AppServ\www\shop_shirts_size`).
2. Create a MySQL database and import any provided SQL in the `db/` folder (if present).
3. Update database credentials in `connectDb.php` and `admin/connectDb.php` to match your environment.
4. Open your browser at `http://localhost/shop_shirts_size`.

## Configuration

- `connectDb.php` (root) — main database connection used by public pages.
- `admin/connectDb.php` — database connection used by admin pages.

Edit the `$host`, `$username`, `$password`, and `$dbname` values in those files to match your MySQL setup.

## Project structure (high level)

- `index.php` — site entry / homepage
- `product.php`, `product_detail.php` — product listing and detail pages
- `connectDb.php` — database connection
- `admin/` — admin area (manage products, orders, invoices, etc.)
- `css/`, `js/`, `img/` — front-end assets
- `db/` — database export(s) (if included)

There are many other PHP pages for checkout, policy, invoices, and utilities — skim the root and `admin/` folder to locate specific handlers.

## Run / Test

Start Apache + MySQL (AppServ). Then visit:

http://localhost/shop_shirts_size

If you see errors, check PHP error logs and ensure DB credentials are correct.

## Contributing

This is a small, legacy-style PHP project. If you want to contribute fixes or updates, open a pull request or send patches. Prefer small, focused changes (e.g., separate one change per PR).

## License

MIT — feel free to reuse and adapt. No warranty.

---
Created/updated: 2025-12-24
