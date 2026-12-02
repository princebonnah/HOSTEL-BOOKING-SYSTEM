# HostelHub Ghana - Student Accommodation Booking Platform

## Folder Structure
- `config/database.php`: Database connection, Paystack API keys, CSRF & notification helpers.
- `includes/header.php` & `includes/footer.php`: Reusable responsive navigation bar, preloader, AOS & Chart.js imports, and footer.
- `assets/css/style.css` & `assets/js/main.js`: Custom styling, hover animations, counters, and loaders.
- `index.php`: Modern homepage with hero search, Ghanaian campus locations, featured hostels, and testimonials.
- `hostels.php` & `hostel_details.php`: Searchable hostel directory, gallery, facilities, Google Maps, reviews, and duplicate-safe booking form.
- `student/dashboard.php`, `student/paystack_init.php`, `student/paystack_verify.php`: Student portal and Paystack GHS payment flow with server-side verification.
- `admin/dashboard.php`: Administrative portal with KPI stats, Chart.js analytics, booking approvals, hostel/room CRUD, and review moderation.
- `database_migration.sql`: Non-destructive SQL upgrade script preserving existing tables.

## Setup in XAMPP
1. Place the `HostelHub` folder inside `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`, select `hostel_db` (or create it), and import `database_migration.sql`.
4. Visit `http://localhost/HostelHub/` in your browser.
