# Personal Task Manager

A web application that helps a user organize daily work. After creating an account and logging in, the user can add tasks with a title, description, due date, priority and status, organize tasks into categories, set reminders for tasks, see dashboard statistics, and update their profile name, email and password.

Built for Field Training 1, Fall 2026/2027, New Mansoura University.

## Team Members

- Member 1 — Authentication: Basil
- Member 2 — Task Management: Mohamed Abbas
- Member 3 — Categories: Menna
- Member 4 — Dashboard and Reports: Ibrahim
- Member 5 — User Profile: Adham
- Member 6 — Database and Integration: Youssef

## Technologies

- Front-End: HTML5, CSS3, vanilla JavaScript (no framework)
- Back-End: PHP with PDO prepared statements
- Database: PostgreSQL, four related tables
- Passwords are hashed with `password_hash` and verified with `password_verify`

## Project Structure

```text
frontend/   pages, css/ and js/
backend/    config/, auth/, tasks/, categories/, reminders/, profile/, reports/, middleware/
database/   task_manager.sql (creates all four tables)
README.md
```

## How to Run the Project

### 1. Required programs

- **XAMPP** — runs the local Apache server and PHP.
- **PostgreSQL** — the database engine this project uses.

### 2. Get the project

Clone the repository into the XAMPP `htdocs` folder, or unzip the submitted archive there.

### 3. Enable the PostgreSQL extensions in PHP

Open `php.ini` from the XAMPP control panel (Apache → Config → PHP (php.ini)) and remove the semicolon at the start of these two lines:

```ini
extension=pdo_pgsql
extension=pgsql
```

Then restart Apache.

### 4. Create the database

Create a database named `task_manager`, then create all four tables (`users`, `categories`, `tasks`, `reminders`) by running the schema file that ships with the project, `database/task_manager.sql`. In PowerShell, from the project folder:

```powershell
psql -U postgres -h localhost -c "CREATE DATABASE task_manager;"
psql -U postgres -h localhost -d task_manager -f database\task_manager.sql
```

Check the tables:

```powershell
psql -U postgres -h localhost -d task_manager -c "\dt"
```

You should see `users`, `categories`, `tasks` and `reminders`.

### 5. Set your database password

Open `backend/config/database.php` and set the password to the PostgreSQL password you chose when installing PostgreSQL. This is a local setting for your machine only.

### 6. Open the project

Start Apache from the XAMPP control panel, then open the login page in your browser:

```text
http://localhost/personal-task-manager-project-web746895432848/frontend/index.html
```

Create an account, log in, and use the navigation bar to move between Dashboard, Tasks, Add Task, Categories, Reminders and Profile.

## How Each Part Works

### Member 1 — Authentication (Basil)

Registration hashes the password before saving it, login verifies it and stores the user id in the session, logout clears and destroys the session, and the middleware blocks protected pages for guests. Protected pages also ask `check_session.php` and send guests back to the login page. Files: `frontend/index.html`, `frontend/register.html`, `backend/auth/register.php`, `backend/auth/login.php`, `backend/auth/logout.php`, `backend/auth/check_session.php`, `backend/middleware/auth.php`.

### Member 2 — Task Management (Mohamed Abbas)

Full task CRUD: create, read, update and delete. Each task has a title, description, due date, priority (`Low`, `Medium`, `High`), status (`Pending`, `In Progress`, `Completed`) and an optional category. Files: `frontend/tasks.html`, `frontend/add-task.html`, `frontend/js/tasks.js`, `backend/tasks/create.php`, `backend/tasks/read.php`, `backend/tasks/update.php`, `backend/tasks/delete.php`.

### Member 3 — Categories (Menna)

Full category CRUD with search by name, duplicate-name prevention, and a task count per category. Files: `frontend/categories.html`, `frontend/js/categories.js`, `backend/categories/create.php`, `backend/categories/read.php`, `backend/categories/update.php`, `backend/categories/delete.php`.

### Member 4 — Dashboard and Reports (Ibrahim)

Counts the logged-in user's tasks by status and shows upcoming and overdue tasks, all from real task data. Files: `frontend/dashboard.html`, `frontend/js/dashboard.js`, `backend/reports/dashboard_stats.php`.

### Member 5 — User Profile (Adham)

Shows the current name and email, updates them with validation and a duplicate-email check, and changes the password after verifying the old one. The user id always comes from the session, never from a form field. Files: `frontend/profile.html`, `frontend/js/profile.js`, `backend/profile/update.php`, `backend/profile/change_password.php`.

### Member 6 — Database and Integration (Youssef)

PostgreSQL database `task_manager` with four related tables: `users`, `categories`, `tasks` and `reminders`. A user owns categories, tasks and reminders; a task can belong to a category and can have reminders. Deleting a user removes their data, deleting a category leaves its tasks uncategorized, and deleting a task removes its reminders. The connection uses PDO with prepared statements. Files: `backend/config/database.php`, `database/task_manager.sql`.

### Reminders

The Reminders page lets the user pick one of their tasks and a date and time, save the reminder, list their reminders, and delete one. Files: `frontend/reminders.html`, `backend/reminders/create.php`, `backend/reminders/read.php`, `backend/reminders/delete.php`.
