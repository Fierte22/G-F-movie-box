# G&F Box XAMPP Setup

1. Copy this project folder into `C:\xampp\htdocs\CPOORT-main`.
2. Open the XAMPP Control Panel and start `Apache` and `MySQL`.
3. Open `http://localhost/phpmyadmin`.
4. Choose the `Import` tab and import `database.sql`.
5. Visit `http://localhost/CPOORT-main/index.php`.

The database connection is in `config.php`.

Default XAMPP settings are already used:

```php
host: 127.0.0.1
database: gf_box
user: root
password: empty
```

Features included:

- User registration stored in MySQL.
- Secure login with `password_hash()` and `password_verify()`.
- PHP sessions and logout.
- Responsive movie grid.
- Live movie search through `search.php`.
- Dark mode toggle saved in the browser.
