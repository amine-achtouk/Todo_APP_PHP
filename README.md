# 📝 Todo App (Task Management System)

A simple, secure, and modern task management web application (Todo List) developed using **PHP** (Procedural Architecture) with a **MySQL** database and a sleek user interface powered by **Tailwind CSS**.

---

## 🚀 Current Features

* **Complete Authentication System:**
    * Secure user registration (with password hashing via `password_hash`).
    * Secure user login and session management (`session_start`).
* **Data Security:** Protected against *SQL Injection* (via PDO prepared statements) and *XSS attacks* (via `htmlspecialchars`).
* **Private User Space:** Each logged-in user can only access, view, and manage their own tasks.
* **Task Management (CRUD Architecture):**
    * Add new tasks dynamically.
    * Real-time display of tasks sorted from newest to oldest.
* **Fully Responsive Interface:** A mobile-first, fluid design that adapts perfectly to smartphones, tablets, and desktops using Tailwind CSS.

---

## 📂 Project Structure

The project follows a clean and organized directory structure to separate the backend logic, configurations, and frontend assets:

```text
├── 📁 assets
│   └── 🎨 style.css         # Global fallback styles (optional after Tailwind integration)
├── 📁 auth
│   ├── 🐘 login.php         # User login form and authentication logic
│   ├── 🐘 logout.php        # Logout script (destroys the current session)
│   └── 🐘 register.php      # New user registration form and logic
├── 📁 config
│   └── 🐘 db.php            # MySQL database connection initialization via PDO
├── 🐘 index.php             # Main entry point (Landing page with smart routing)
└── 🐘 tasks.php             # Main dashboard (Displays and adds tasks)
└── 🐘 modifier.php
└── 🐘 supprimer.php

🛠️ Technologies Used
Backend: PHP (PDO)

Database: MySQL

Frontend: HTML5, Tailwind CSS (via CDN)

⚙️ Configuration & Installation
Clone or move this project folder into your local server directory (e.g., C:/wamp64/www/Todo_App).

Create a database in your phpMyAdmin (named todo_db or any name you prefer).

Create the required tables by executing the following SQL queries:

SQL
-- Create Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Create Tasks Table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
Adjust the database connection credentials inside your config/db.php file.

Open your web browser and navigate to: http://localhost/Todo_App/

🚧 Work in Progress (Upcoming Features)
[!NOTE]
The application is fully functional for user authentication and task creation. The following features are currently being modified and built, and will be available soon:

Modify Task (modifier.php): Allow users to edit the task title or toggle the status between En cours (⏳) and Terminée (✅).

Delete Task (supprimer.php): Allow users to permanently remove a specific task from the database after a confirmation prompt.


---

### What's next?
Whenever you are ready to start coding the **Modify** (`modifier.php`) or **Delete** (`supprimer.php`) backend scripts in PHP, let me know and we can build them together step-by-step!