# StudyShare

StudyShare is a full stack student notes sharing website built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features

- User signup and login
- Admin login and dashboard
- Upload PDF notes only
- Download notes with download counter
- Notes filtered by branch and subject
- Search notes by title or subject
- Latest uploaded notes on homepage
- Notes rating system
- Contact form with database storage
- Google AdSense placeholder sections
- Responsive modern UI

## Pages

- Home Page
- Login Page
- Signup Page
- Upload Notes Page
- Notes Download Page
- Admin Dashboard
- Contact Page

## Admin Demo Login

- Email: `admin@studyshare.com`
- Password: `Admin@123`

## Project Structure

- `index.php` - homepage
- `login.php` / `signup.php` / `logout.php` - authentication
- `upload.php` - PDF upload page
- `notes.php` - search and download page
- `download.php` - file download handler
- `rate_note.php` - rating handler
- `contact.php` - contact form
- `admin/dashboard.php` - admin panel
- `includes/` - config, helper functions, shared layout
- `assets/css/style.css` - UI styling
- `assets/js/main.js` - navigation and small UI interactions
- `database/studyshare.sql` - MySQL database schema
- `uploads/` - uploaded PDF files

## Run On XAMPP

1. Install XAMPP and start `Apache` and `MySQL`.
2. Copy the project folder to `C:\xampp\htdocs\StudyShare`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `studyshare` or import `database/studyshare.sql`.
5. If your MySQL credentials are different, update `includes/config.php`.
6. Make sure the `uploads` folder is writable.
7. If large PDFs fail, update `upload_max_filesize` and `post_max_size` in XAMPP `php.ini` to at least `15M`, then restart Apache.
8. Open the website at `http://localhost/StudyShare/`.

## Database Notes

- Required tables `users` and `notes` are included.
- Extra tables `note_ratings` and `contact_messages` are added for the rating system and contact form.
- The `users` table includes a `role` column for admin management.
- The `notes` table includes `download_count`, `rating_total`, and `rating_count` for extra features.

## Google AdSense

AdSense code is not included because every account has its own publisher script. Replace the placeholder ad blocks in:

- `index.php`
- `notes.php`

with your own AdSense code snippet.
