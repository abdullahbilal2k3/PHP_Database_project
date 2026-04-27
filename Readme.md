## Book Request Management System
This is a web-based application built with PHP and MySQL to manage book requests through a tiered access system. The project features real-time data fetching via the Google Books API and follows specific security protocols for user data protection.

### Project Features
### 1. User Roles and Access Control
The system implements Role-Based Access Control (RBAC) with three distinct levels:

User: Can register, log in, and submit requests for specific book categories.

Admin: Has access to view all incoming requests and update their processing status.

Superadmin: Holds full system privileges, including the ability to manage the database and delete user accounts.

### 2. External API Integration
Google Books API: The system connects to Google's servers to pull book titles and author information based on user-selected categories.

Fallback Mechanism: To ensure the application remains functional if the API limit is reached or the connection fails, the system is programmed to switch to a local data backup automatically.

Rate Limiting: A security check is in place to prevent users from making more than one request every two minutes, protecting the system from spam.

### 3. Security and Data Validation
Credential Protection: All user passwords are encrypted using the Bcrypt hashing algorithm before being stored in the database.

Database Security: I have used PHP Data Objects (PDO) with prepared statements for every query to prevent SQL injection attacks.

Input Cleaning: User-provided data is filtered using sanitization functions to prevent cross-site scripting (XSS).

Session Management: Security checks are included at the top of every restricted page to ensure only authorized sessions can access the dashboards.

## Technical Stack
#### Backend: PHP 8.x

#### Database: MySQL

#### Frontend: HTML5 and CSS3

#### API: Google Books API (v1)

#### Version Control: Git

## Project Structure
#### admin/: Contains the logic and dashboard for administrative tasks.

#### superadmin/: Contains user management and deletion tools.

#### user/: Handles registration, login, and the book request interface.

#### config/: Contains the database connection settings.

#### includes/: Stores the authentication scripts used across the site.

## Setup Instructions
Clone the repository to your local machine.

Create a MySQL database named "book_system".

Import the SQL tables provided in the database folder.

Update the "config/db.php" file with your local database credentials (host, username, and password).

Place the project folder in your local server directory (such as XAMPP htdocs) and access it via your browser.

## Error Handling
The application uses a private error logging system. Instead of showing technical database errors to the user, the system writes them to a file named "error_log.txt". This keeps the interface clean and prevents hackers from seeing technical details about the server.