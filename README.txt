1. Project Structure
The project is organized into a main directory containing user-facing PHP pages and an includes subdirectory for core functionalities like database connections and helper functions. This modular structure makes the application easier to manage and extend.

/notes_app
│
├── includes/
│ ├── db.php         # Handles the database connection logic.
│ └── functions.php  # Intended for reusable helper functions (e.g., redirects, sanitization).
│
├── signup.php       # User registration page and logic.
├── login.php        # User login page and authentication logic.
├── dashboard.php    # Main page for logged-in users to view their notes.
├── add_note.php     # Form and logic for creating a new note.
├── edit_note.php    # Form and logic for updating an existing note.
├── delete_note.php  # Logic for deleting a note.
├── logout.php       # Destroys the user session to log them out.
├── README.txt       # Project documentation.
└── style.css        # Optional stylesheet for the user interface.
2. Core Components
The application is built around several key scripts that handle authentication, session management, and database operations for the notes.

Authentication and Session Management
signup.php: This script handles new user registration. It takes a username and password, checks if the username already exists, hashes the password using password_hash(), and inserts the new user into the users table.

login.php: This is the authentication hub. It verifies submitted credentials against the database using password_verify(). For security, it implements a rate-limiting feature to prevent brute-force attacks by tracking failed login attempts in the session. Upon successful login, it creates a session ($_SESSION['username']) to identify the user across the application.

logout.php: A simple but crucial script that terminates the user's session by calling session_unset() and session_destroy(), effectively logging them out and redirecting them to the login page.

Notes (CRUD) Functionality
The application provides full Create, Read, Update, and Delete (CRUD) functionality for notes, with each operation tied to the logged-in user.

dashboard.php (Read): This is the main view after login. It retrieves the logged-in user's ID and fetches only the notes associated with that user_id from the notes table, ensuring users can only see their own notes. It then displays them in a list with options to edit or delete each one.

add_note.php (Create): Presents a form for adding a new note. When submitted, it associates the new note with the logged-in user's user_id before inserting it into the database.

edit_note.php (Update): Fetches a specific note's data, but only if it belongs to the currently logged-in user. It populates a form with this data, and upon submission, updates the record in the notes table. This ownership check is critical for security.

delete_note.php (Delete): Deletes a note from the database. It requires the note id and confirms that the note belongs to the logged-in user_id before performing the deletion, preventing users from deleting others' notes.

3. Functionality
The components work together to create a secure, multi-user note-taking application. The entire workflow is governed by PHP sessions.

Registration & Login: A new user first creates an account on signup.php. Their password is automatically hashed for security. They can then log in via login.php.

Session Start: Upon successful login, a session is initiated, and the user is redirected to dashboard.php.

Data Isolation: Every script that handles notes (dashboard.php, add_note.php, edit_note.php, delete_note.php) first checks for an active session. It then retrieves the current user_id based on the session's username. All database queries for notes are filtered by this user_id, ensuring a user can only interact with their own data.

CRUD Operations:

The user views all their notes on the dashboard.

They can click "Add New Note" to go to add_note.php and create a note.

On the dashboard, they can click "Edit" on any note, which takes them to edit_note.php with the note's data pre-filled.

Clicking "Delete" on a note triggers delete_note.php, which removes the note after a confirmation prompt.


Security: Throughout the application, prepared statements are used for all database queries, which is the primary defense against SQL injection attacks. User input is also sanitized or escaped (e.g., with htmlspecialchars()) before being displayed to prevent XSS attacks.

4. Usage & Extension
Setup Instructions
To get the application running locally, follow these steps based on the README.txt file:


Server Environment: Install a local server environment like XAMPP.


Database Creation: Use phpMyAdmin or a similar tool to create a new database named notes_app_db.

Table Setup: Execute the following SQL queries to create the necessary tables:


users table:

SQL

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

notes table:

SQL

CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

Database Configuration: Edit the includes/db.php file and ensure the credentials ($servername, $dbusername, $dbpassword, $dbname) match your local setup.

Run: Place the project folder in your server's root directory (e.g., C:/xampp/htdocs/) and navigate to http://localhost/notes_app/signup.php to create your first account.

How to Extend the Code
Implement Helper Functions: The code calls functions like redirect() and sanitize_input(). You should implement these in includes/functions.php to centralize their logic.

Improve the UI: Use the style.css file to add styling and improve the user experience. You could implement a framework like Bootstrap for a more modern look.

Add AJAX: Modify the dashboard to use AJAX for creating, editing, and deleting notes without requiring a full page reload. This will make the app feel faster and more responsive.

Add Features: Introduce new functionality like a search bar to filter notes, the ability to categorize notes with tags, or a "last updated" timestamp on the dashboard.
