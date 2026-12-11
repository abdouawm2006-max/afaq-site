# AFAQ Scientific Club Website

Arabic website for AFAQ Scientific Club, including a PHP registration endpoint and an admin dashboard.

## Important: GitHub Pages limitation

GitHub Pages serves static files only. It does **not** execute PHP and does not provide a MySQL database. This project therefore cannot run fully on GitHub Pages. Use GitHub to store the source code, then deploy the PHP project to a PHP hosting provider that supports PHP 8+, MySQL/MariaDB, PDO MySQL, file uploads, and HTTPS.

## Project files

- `index.html` — public website.
- `script.js` — menu, reveal effects, photo preview, and registration form submission.
- `register.php` — validates and stores registration requests.
- `admin.php` — protected admin dashboard.
- `config.php` — database connection and shared security helpers.
- `database.sql` — creates the required database tables.
- `create_admin.php` — command-line utility to create an administrator.
- `.htaccess` — Apache access restrictions; ignored by GitHub Pages.

## Deployment steps

1. Create a MySQL database on your PHP host.
2. Import `database.sql` into that database (using phpMyAdmin or the host's database tool).
3. Upload the project files to the PHP host's public web directory.
4. Set environment variables on the host: `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`. Alternatively, create an untracked `config.local.php` on the server defining those four constants. Never commit real credentials to GitHub.
5. Ensure the `uploads/` directory is writable by PHP.
6. From the server terminal, run `php create_admin.php` and choose an administrator username and a strong password of at least 12 characters. Do not expose this utility publicly; remove `create_admin.php` from the server after creating the admin account.
7. Enable HTTPS and test a registration, then sign in at `/admin.php`.

## Push to GitHub

Create an empty GitHub repository, then run these commands from this folder:

```bash
git init
git add .
git commit -m "Prepare AFAQ club website"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git push -u origin main
```

Replace the remote URL with your own repository URL. Do not upload database credentials, real member data, or uploaded identity photos.
