GOVERNMENT COLLEGE WEBSITE — SETUP (XAMPP)

1. Install XAMPP and start Apache + MySQL.
2. Copy the government_college_website folder into:
   C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin
4. Import database.sql (choose the file from this project).
   It creates database: government_college
5. Check config/database.php. XAMPP defaults are user root and blank password.
6. Open: http://localhost/government_college_website/
7. Create the first admin by visiting ONCE:
   http://localhost/government_college_website/admin/setup_admin.php
   Default local demo login:
   Email: admin@college.local
   Password: ChangeMe123!
8. IMPORTANT: Immediately delete admin/setup_admin.php after creating the admin.
   Change the demo admin password before putting the site online.
9. Admin panel: http://localhost/government_college_website/admin/login.php

FEATURES
- Public home, about, courses, admission, notices and contact pages
- Student registration and login with password_hash/password_verify
- Student dashboard and logout
- Admin login, dashboard, student list, publish/delete notices

IMPORTANT SECURITY / PRODUCTION NOTES
- This is a learning-project starter, not a production-ready college ERP.
- Before public hosting: add CSRF protection, rate limiting, HTTPS, password reset,
  email verification, role/permission controls, audit logs, backups and privacy notice.
- Restrict admin setup, remove setup_admin.php, use a strong unique admin password.
- Replace placeholder contact details and sample course information with verified details.
- Do not collect sensitive student documents until secure upload/storage controls exist.
