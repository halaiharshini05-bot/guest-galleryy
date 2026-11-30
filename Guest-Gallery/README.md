# Guest Gallery

A PHP + MySQL visitor photo gallery with visitor registration, PIN-protected personal galleries, consent-aware shared slideshow, and an admin dashboard.

## Requirements
- Windows with XAMPP (Apache, PHP 8.0+ and MySQL/MariaDB)
- PHP extensions: PDO MySQL, fileinfo, mbstring, GD (recommended)
- Modern browser

## Setup
1. Extract `Guest-Gallery.zip` into `C:\xampp\htdocs\Guest-Gallery`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`, choose **Import**, and import `database/guest_gallery.sql`.
4. Check `config/database.php`. Defaults are host `127.0.0.1`, database `guest_gallery`, user `root`, empty password. Change these for your local MySQL setup.
5. Ensure PHP can write to the `uploads` folder. Do not make this folder publicly browsable.
6. Visit `http://localhost/Guest-Gallery/admin/create_admin.php` and create the first admin account. Use a strong password (minimum 12 characters).
7. **Immediately delete `admin/create_admin.php` after creating the admin account.**
8. Open `http://localhost/Guest-Gallery/`.

## Main pages
- New visitor: `/visitor/register.php`
- Returning visitor: `/visitor/login.php`
- Personal gallery: `/visitor/my_photos.php`
- Admin: `/admin/login.php`
- Shared display: `/slideshow/display.php`

## Important notes
- The default public-display consent is required at registration in this starter implementation. Do not display anyone's photos publicly without informed permission.
- A visitor's personal gallery is protected by Visitor ID + PIN. PINs and admin passwords are stored using PHP password hashing.
- Photo files are stored under `uploads/`; `.htaccess` denies direct web access on Apache. The PHP image endpoints check authorization/consent.
- Photos are limited to JPG/JPEG/PNG/WEBP and 5 MB each.
- The shared slideshow checks for new photos every 10 seconds and advances every 5 seconds.
- This is a local development starter. Before public internet deployment, add HTTPS, rate limiting, stronger operational logging, backup/retention procedures, and a proper administrator account recovery process.
- There is no live deployed URL yet. The project can be pushed to a public GitHub repository after testing.

## Troubleshooting
- If database connection fails, confirm MySQL is running and credentials/database name match.
- If photos fail to upload, check PHP `upload_max_filesize` and `post_max_size` (set both above 5M, e.g. 10M) and folder write permissions.
- If your project folder has a different name, update `APP_URL` in `config/bootstrap.php` or set the `APP_URL` environment variable.
