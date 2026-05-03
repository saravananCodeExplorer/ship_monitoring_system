# Ship Environmental Management System - Full Project Documentation

## Project Information
- **Project Name:** Ship Environmental Management System (SEMS)
- **Version:** 1.0.0
- **Purpose:** Monitor ship environmental sensors and manage regulatory compliance.

## 🛠️ Technology Stack
- **Frontend:** HTML5, CSS3 (Vanilla), Bootstrap 5.3, Google Fonts.
- **Backend:** PHP 7.4+ (MySQLi).
- **Database:** MySQL.

## 📂 Folder Structure
- `/includes`: Shared layout components (Headers, Footers).
- `/php`: Backend logic (Login, CRUD operations, DB Connection).
- `/db`: Database schema SQL file.
- `/images`: UI assets and backgrounds.
- `/js`: Custom JavaScript for sensors and theme toggling.

## 🚀 Key Features
1. **Dynamic Dashboard:** Live sensor simulation and operational readiness cards.
2. **Environmental Modules:** Compliance, Waste, Training, and Drills management.
3. **Inbound Messages:** Public inquiries stored in MySQL for admin review.
4. **Theme Switcher:** Seamless Dark/Light mode integration with persistence.
5. **Secure Authentication:** Session-based login with password security.

## 🔧 Installation Steps
1. Copy the folder to `C:\xampp\htdocs\`.
2. Open XAMPP and start Apache and MySQL.
3. Go to `http://localhost/phpmyadmin/` and create `ship_monitoring` DB.
4. Import `db/ship_monitoring.sql`.
5. Open `http://localhost/ship/ship_monitoring_system/` in your browser.

## 🔒 Security Measures
- **SQL Injection Prevention:** All queries use Prepared Statements.
- **Unauthorized Access:** Every internal page is protected by `auth_check.php`.
- **UI Safety:** XSS protection using `htmlspecialchars()` for all user-generated content.

---
© 2025 Ship Monitoring System. All Rights Reserved.
