# Notes App

A simple PHP & MySQL Notes App with **user authentication** and **CRUD functionality**.  
Users can register, log in, create, edit, and delete their personal notes. Built with **security and clean code** in mind.

---

## Features

- User registration with **hashed passwords**  
- Secure login with **sessions**  
- Create, Read, Update, Delete (**CRUD**) notes  
- Only logged-in users can access their own notes  
- Prepared statements to prevent **SQL injection**  
- Modular structure for easy understanding and extension  

---

## Project Structure

notes_app/
│
├── includes/
│ ├── db.php # Database connection
│ └── functions.php # Reusable helper functions
│
├── signup.php # User registration
├── login.php # Login system
├── dashboard.php # User dashboard (view notes)
├── add_note.php # Add new note
├── edit_note.php # Edit note
├── delete_note.php # Delete note
├── logout.php # Log out
└── style.css # Optional CSS

yaml
Copy code

---

## Setup Instructions

1. **Install XAMPP** (or any PHP & MySQL server)  
2. **Create a new database** in phpMyAdmin:

```sql
CREATE DATABASE notes_app_db;
Create users table:

sql
Copy code
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
Create notes table:

sql
Copy code
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
Configure database connection in includes/db.php:

php
Copy code
<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = ""; // your XAMPP password, usually empty
$dbname = "notes_app_db";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
Start XAMPP, place notes_app in htdocs, and open in browser: