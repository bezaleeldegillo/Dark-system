# Capstone Defense Grading and Revision Tracking System

PHP 8.1+, PDO, Bootstrap 5, MySQL/MariaDB app based on the supplied FRS and ERD.

## XAMPP

1. Place this folder at C:\xampp\htdocs\darksystem.
2. Start Apache and MySQL.
3. Import database/schema.sql, then database/seed.sql in phpMyAdmin.
4. Run composer install from this folder. The optional database/seed.php also creates demo data.
5. Open http://localhost/darksystem/.

Default connection: 127.0.0.1, database capstone_grading, user root, blank password. Override with DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS. Set APP_URL to the full app URL when it is not http://localhost/darksystem.

Demo accounts: admin, panel1, adviser1, student1, student2. Password: ChangeMe123! Change it before using real records.

Composer installs PHPMailer and Dompdf. Configure SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD, SMTP_FROM and SMTP_SECURE through environment variables. Password recovery uses emailed, expiring reset links, so SMTP must be configured. SMTP secrets are not committed. Without Dompdf the score sheet is print-ready HTML.

Coordinator manages users, rubric, groups, schedules, results, release, and revision status. Panelists see their own assigned defenses and scores. Advisers see advised groups. Students see grade/comments only after release and can mark Pending revisions Fixed.
