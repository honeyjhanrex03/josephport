# Joseph Renz Binondo - Professional Portfolio

A fully dynamic, database-driven professional portfolio and administration dashboard designed to showcase projects, skills, services, and educational background. This system is completely manageable via a secure backend dashboard, eliminating the need to hardcode content.

## 🚀 Features

### Public Portfolio
- **Dynamic Content:** All skills, services, projects, certificates, and profile information are pulled live from the database.
- **Dark Premium Aesthetic:** A modern, sleek dark mode design featuring glassmorphism elements and smooth micro-animations.
- **Fully Responsive:** Highly optimized for both desktop and mobile viewing.
- **Contact Automation:** Integrated with the Brevo SMTP API to automatically send email receipts to clients and instant notifications to the administrator.
- **Extensionless URLs:** Clean, professional `.htaccess` routing (no `.php` visible in the URL).

### Admin Dashboard (`/admin/`)
- **Secure Authentication:** Protected administrative portal with dynamic table provisioning.
- **Full CRUD Operations:** Add, edit, or remove projects, skills, services, certificates, and profile data instantly.
- **Advanced Image Management:** Upload multiple images per project and granularly manage existing gallery items.
- **Message Inbox:** Read and manage incoming messages sent from the public contact form.
- **Environment Aware:** Automatically detects whether it is running on a local XAMPP environment or a live production server (InfinityFree) and connects to the appropriate database.

## 🛠️ Technology Stack
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.3, SweetAlert2, Chart.js
- **Backend:** PHP 8+
- **Database:** MySQL (PDO)
- **Email API:** Brevo

## 📦 Local Installation (XAMPP)

1. **Clone or Download** this repository into your `htdocs` folder (e.g., `C:\xampp\htdocs\joseph`).
2. **Start Services:** Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. **Database Setup:**
   - Open [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
   - Create a new database named `joseph_portfolio`.
   - Import the `database/joseph_portfolio.sql` file provided in this repository.
4. **Launch Application:**
   - Visit `http://localhost/joseph/` to view the public site.
   - Visit `http://localhost/joseph/admin/login` to access the dashboard.
5. **Default Admin Credentials:**
   - **Username:** `admin`
   - **Password:** `admin123`
   *(The system will automatically create the `admin_users` table and seed this account upon your first visit if it does not exist).*

## 🌐 Production Environment (InfinityFree)

This project is configured out-of-the-box for deployment on InfinityFree. 
- The `config/db.php` file automatically swaps to the production `if0_42012499_joseph_portfolio` credentials when deployed.
- The `.htaccess` file is pre-configured to handle extensionless URLs efficiently on InfinityFree servers.

## 📝 Author
**Joseph Renz Binondo**
