# Noodle Learning System (Prototype)

> **Note:** This project is a **prototype** developed for demonstration and educational purposes. It showcases the core functionalities of a learning management system.

Noodle Learning System is a PHP-based web application designed to facilitate online education for universities. It provides a comprehensive platform for administrators, lecturers, and students to manage courses, assignments, exams, and communications.

## 🌟 Features

### 👨‍💼 Administrator
* **User Management:** Create, update, and manage accounts for lecturers and students.
* **System Oversight:** Monitor platform activities and maintain overall system settings.

### 👩‍🏫 Lecturer
* **Course Management:** Create and manage course details, schedules, and materials.
* **Assessments:** Upload assignments, create quizzes/exams, and grade student submissions.
* **Communication:** Post announcements and message students directly.
* **Reporting:** Generate and download reports on student performance.

### 👨‍🎓 Student
* **Course Enrollment:** View available courses and schedules.
* **Assessments:** Submit assignments and take online quizzes/exams.
* **Grades:** View grades for assignments and exams.
* **Communication:** Message lecturers and provide feedback.

## 🛠️ Technology Stack
* **Frontend:** HTML, CSS, JavaScript
* **Backend:** PHP
* **Database:** MySQL

## 📂 Project Structure
* `database/` - Contains the database schema (`noodle_learning_system.sql`).
* `src/` - Contains the source code (PHP, CSS, Images, Uploads) for the web application.

## 🚀 Installation & Setup

1. **Prerequisites:** Ensure you have a local server environment like XAMPP, WAMP, or MAMP installed.
2. **Clone Repository:** Clone this repository to your local machine.
3. **Database Setup:**
   * Open phpMyAdmin.
   * Create a new database named `sdp` (or update `conn.php` if using a different name).
   * Import the `database/noodle_learning_system.sql` file into your newly created database.
4. **Deploy Application:**
   * Copy the contents of the `src/` folder to your server's web root directory (e.g., `htdocs` for XAMPP or `www` for WAMP).
5. **Access the Application:** Open your web browser and navigate to `http://localhost/login.php` (or the appropriate path based on your web root setup).

## 📄 Credentials (Prototype Data)
You can use the following default credentials to test the prototype roles (as populated in the SQL dump):
* **Admin:** `admin1@gmail.com` / `admin1`
* **Lecturer:** `lecturer1@gmail.com` / `lecturer2`
* **Student:** `student1@gmail.com` / `student1`
