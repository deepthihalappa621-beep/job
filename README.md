# Job Portal – Student Registration and Application System

A full-stack, Naukri.com-inspired Student Registration and Candidate Directory built with **HTML5, CSS3, Bootstrap 5, Bootstrap Icons, JavaScript, jQuery, PHP (PDO), and MySQL**.

## Local Setup & Execution (XAMPP)

1. **Install & Launch XAMPP:**
   - Open **XAMPP Control Panel**.
   - Click **Start** next to **Apache** and **MySQL**.

2. **Place Project in `htdocs`:**
   - Copy the `job-portal` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (macOS).

3. **Create & Import MySQL Database:**
   - Open Google Chrome and navigate to: `http://localhost/phpmyadmin/`
   - Click **Import** in the top navigation bar.
   - Click **Choose File** and select `job-portal/database/student_registration.sql`.
   - Click **Import** at the bottom. This automatically creates `student_registration_db` and the `students` table.

4. **Verify Database Configuration (`config.php`):**
   - Default XAMPP settings are pre-configured:
     - `DB_HOST`: `localhost`
     - `DB_NAME`: `student_registration_db`
     - `DB_USER`: `root`
     - `DB_PASS`: `""` (empty)

5. **Run the Application in Chrome:**
   - Open: `http://localhost/job-portal/`

---

## Cloud Deployment Guide (InfinityFree / 000webhost / AwardSpace)

1. **Create a Free PHP/MySQL Cloud Hosting Account:**
   - Sign up on a PHP + MySQL host such as **InfinityFree** (`https://www.infinityfree.com`) and create a free subdomain (e.g., `campus-jobportal.infinityfreeapp.com`).

2. **Create Cloud MySQL Database:**
   - Open the hosting **Control Panel (cPanel / VistaPanel)** -> **MySQL Databases**.
   - Create a new database (e.g., `epiz_12345678_student_db`).
   - Note down the **MySQL Hostname** (e.g., `sql302.infinityfree.com`), **Database Name**, **Username**, and **Password**.
   - Open **phpMyAdmin** from the control panel, select your new database, and import `database/student_registration.sql` (remove the `CREATE DATABASE` and `USE` lines if your host restricts creating databases via SQL).

3. **Update `config.php` for Production:**
   ```php
   define('BASE_URL', '[https://your-live-domain.infinityfreeapp.com/](https://your-live-domain.infinityfreeapp.com/)');
   define('DB_HOST', 'sql302.infinityfree.com');
   define('DB_NAME', 'epiz_12345678_student_db');
   define('DB_USER', 'epiz_12345678');
   define('DB_PASS', 'your_cpanel_password');