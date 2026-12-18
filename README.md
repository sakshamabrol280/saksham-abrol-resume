# Saksham Abrol — PHP resume website

This is a read-only, multi-page resume website built with PHP, MySQL, and jQuery. Resume content is read from MySQL; the pages have no input forms.

## Setup

1. Create a MySQL database and import `schema.sql` with phpMyAdmin.
2. Copy `config.example.php` to `config.php` and set the database host, name, username, and password.
3. Upload this folder's contents to the PHP host's web root. Keep `profile-photo.jpg` in place.
4. Open the host URL. `index.php` is the home page.

The web host must provide PHP with PDO MySQL enabled and a MySQL database. `config.php` is ignored by Git so database credentials are not committed. Create the empty database in your hosting panel first, select it in phpMyAdmin, and then import `schema.sql`.

