# Zedcore

An online shop built with PHP, MySQL and JavaScript. Buyers search products, use a cart and wishlist, pay and see their orders. Users can open a shop and sell. Admins manage users, products, orders and reports from a separate panel.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?logo=jquery&logoColor=white)
![Semantic UI](https://img.shields.io/badge/Semantic_UI-35BDB2?logo=semanticuireact&logoColor=white)
![PHPMailer](https://img.shields.io/badge/PHPMailer-4F5B93?logo=php&logoColor=white)

## Screenshots

![Home](docs/home.png)

![Product](docs/product.png)

![Cart](docs/cart.png)

![Admin panel](docs/admin.png)

The screenshots use made up sample data and generated placeholder images.

## What it does

- Sign up, sign in and password reset with an emailed code
- Product search and filters, cart, wishlist, invoices and order history
- Seller accounts to add and update products
- Admin panel where each admin gets their own permissions
- Chat between buyers and admins
- Payments through PayHere (demo values only)
- Order and account emails with PHPMailer

## Setup

Runs on PHP 8.2 or newer with MySQL 8.

1. Put the folder in your web server's root and name it `project` (`htdocs` in XAMPP). The payment return links use that name.

2. Import `database/zedcore.sql`, then `database/starter-data.sql`. They contain the tables and the fixed lookup rows the shop needs (gender, status, months, product conditions, provinces, districts, a few cities, delivery fees, admin and seller permissions), no user data. The cities and delivery fees are samples, change them to suit. If you already have a database from an older version, do not import; run `database/security-migration.sql` on it instead.

3. Copy `Process/config.example.php` to `Process/config.php` and fill it in: the database, your SMTP account for sending mail (admin sign-in sends an email, so it needs working SMTP), `base_url` for the links in emails and `support_email` for the admin who answers the chat.

4. Create the first admin. Make a password hash:

   ```
   php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
   ```

   Then run this with your email and the hash:

   ```sql
   INSERT INTO admin (admin_email, fname, lname, role, password, added_date, gender_gender_id, status, req_password)
   VALUES ('you@example.com', 'First', 'Admin', 'Owner', 'PASTE_HASH_HERE', NOW(), 1, 1, 0);

   INSERT INTO admin_cat (admin_email, cat_id) VALUES
   ('you@example.com', 1), ('you@example.com', 2), ('you@example.com', 3), ('you@example.com', 5),
   ('you@example.com', 6), ('you@example.com', 7), ('you@example.com', 8), ('you@example.com', 9);
   ```

   The chat stores messages against customer accounts, so also sign up once on the site with the `support_email` address.

5. Open `http://localhost/project/index.php`. The admin login is `adminlogin.php`.

`ProductPic/` and `profilepic/changed/` must be writable for image uploads.

## Tests

```
php tests/passwords_test.php
php tests/escape_test.php
```

## License

Free to use and modify for learning and personal projects. Not for commercial use or resale without written permission, see [LICENSE](LICENSE). Bootstrap, Semantic UI, jQuery and PHPMailer keep their own licenses.
