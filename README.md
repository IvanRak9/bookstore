# KnyhaKrai: online bookstore

An online bookstore with a customer-facing shop and an admin panel, written in PHP and MySQL without a framework. The interface is in Ukrainian.

![Home page](screenshots/home.jpg)

## Features

**Shop**

- Catalog with categories, search, sorting and pagination
- Live search suggestions
- Book pages with ratings and moderated reviews
- Cart, checkout and wishlist
- Registration, login and a customer profile
- News and gallery

**Admin panel**

- Dashboard with revenue, orders and best-selling books
- Management of books, categories, authors, orders, users, reviews, news, gallery and pages

| Catalog | Book page |
| --- | --- |
| ![Catalog](screenshots/catalog.jpg) | ![Book page](screenshots/book.jpg) |

| Cart | Admin dashboard |
| --- | --- |
| ![Cart](screenshots/cart.jpg) | ![Admin dashboard](screenshots/admin-dashboard.jpg) |

## Tech stack

PHP 8, MySQL, JavaScript, HTML, CSS, Chart.js

## How it works

- Custom MVC structure: every request goes through `public/index.php`, which routes it to a controller
- Database access through PDO with prepared statements
- Passwords hashed with bcrypt
- The cart is kept in the browser, and an order is saved to the database at checkout

## Getting started

You need PHP 8 with the `pdo_mysql` extension, and MySQL or MariaDB.

1. Clone the repository:

   ```bash
   git clone https://github.com/IvanRak9/bookstore.git
   cd bookstore
   ```

2. Import the database with sample books:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. Set your database user and password in `config/database.php`.

4. Create passwords for the sample accounts. The script prints them once, so save them:

   ```bash
   php database/setup.php
   ```

5. Start the server:

   ```bash
   php -S localhost:8000 -t public
   ```

Open http://localhost:8000. Customers and administrators use the same login page, `/login`, and the admin panel is at `/admin/dashboard`.

**Apache:** enable `mod_rewrite` and use `public/` as the document root. If the project is in a subfolder, such as XAMPP's `htdocs/bookstore`, set `RewriteBase /bookstore/public/` in `public/.htaccess`.

## Project structure

```
app/          controllers, models and views
config/       database and site settings
database/     schema, sample data and the setup script
public/       entry point, styles and scripts
screenshots/  images for this README
```
