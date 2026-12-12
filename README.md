# Internship Project

Restaurant management system developed during internship.

## Tech Stack
- PHP
- Oracle Database
- OCI8
- XAMPP

## Local Setup
1. Install XAMPP with PHP OCI8 enabled and install/configure Oracle Database.
2. Copy `config.local.example.php` to `config.local.php`.
3. Update the username, password, and Oracle connect string in `config.local.php`.
4. Place the project in your XAMPP `htdocs` directory and open it through localhost.

The local `config.local.php` file is ignored by Git and must never be committed. Do not reuse credentials that were previously committed; rotate them in Oracle first.
