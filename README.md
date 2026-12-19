# Personal Task Manager

## Project Overview

Personal Task Manager is a web application that helps a user organize daily work. After creating an account and logging in, the user can add tasks with a title, description, due date, priority and status, organize tasks into categories, see dashboard statistics, set reminders for tasks, and update their profile name, email and password.

## Team Members

- Member 1 — Authentication: Basil
- Member 2 — Task Management: Mohamed Abbas
- Member 3 — Categories: Menna
- Member 4 — Dashboard and Reports: Ibrahim
- Member 5 — User Profile: Adham
- Member 6 — Database and Integration: Youssef

## How to Run the Project

### 1. Required programs

- **XAMPP** — runs the local Apache server and PHP.
- **PostgreSQL** — the database.

> **Important:** while installing PostgreSQL you will set a password for the main user (`postgres`). Remember it, you will need it below.

### 2. Put the project files in place

Put the project folder inside the `htdocs` folder of your XAMPP installation. The final path should look like this:

```
C:\xampp\htdocs\personal-task-manager-project-web746895432848
```

### 3. Enable PostgreSQL in XAMPP

XAMPP blocks the PostgreSQL connection by default. To enable it:

1. Open the **XAMPP Control Panel**.
2. Next to **Apache**, click **Config**, then choose **`PHP (php.ini)`**.
3. Press **`Ctrl + F`** and search for `pgsql`.
4. Remove the semicolon (`;`) from these two lines only:

```
extension=pdo_pgsql
extension=pgsql
```

5. Save the file and restart **Apache** from the XAMPP Control Panel.

### 4. Create the database and the tables

1. Open **SQL Shell (psql)** from the Windows Start menu.
2. Press **Enter** for the default `Server`, `Database`, `Port` and `Username` values until you reach:

```
Password for user postgres:
```

3. Type the password you set while installing PostgreSQL and press **Enter**. The characters do not appear on screen while you type.
4. Create the database:

```sql
CREATE DATABASE task_manager;
```

5. Connect to it:

```
\c task_manager
```

6. Create all four tables (`users`, `categories`, `tasks`, `reminders`) by running the schema file that ships with the project, `database/task_manager.sql`. In PowerShell, from the project folder:

```
psql -U postgres -h localhost -d task_manager -f database\task_manager.sql
```

7. Check that the tables were created:

```
\dt
```

You should see `users`, `categories`, `tasks` and `reminders`.

### 5. Set your database password

Open `backend/config/database.php` and write your own PostgreSQL password in the password line, on your machine only. Do not push this change.

### 6. Open the project

Start **Apache** from the XAMPP Control Panel, then open:

```
http://localhost/personal-task-manager-project-web746895432848/frontend/index.html
```

## Member 1 — Authentication (Basil)

Registration hashes the password before saving it, login verifies it and stores the user id in the session, logout clears and destroys the session, and the middleware blocks protected pages for guests. Files: `frontend/index.html`, `frontend/register.html`, `backend/auth/register.php`, `backend/auth/login.php`, `backend/auth/logout.php`, `backend/auth/check_session.php`, `backend/middleware/auth.php`.

## Member 2 — Task Management (Mohamed Abbas)

Full task CRUD: create, read, update and delete. Each task belongs to the logged-in user and has a title, description, due date, priority (Low, Medium, High) and status (Pending, In Progress, Completed), and can be linked to a category. Files: `frontend/tasks.html`, `frontend/add-task.html`, `frontend/css/tasks.css`, `frontend/js/tasks.js`, `backend/tasks/create.php`, `backend/tasks/read.php`, `backend/tasks/update.php`, `backend/tasks/delete.php`.

## Member 3 — Categories (Menna)

Full category CRUD for the logged-in user, with duplicate-name checks and a task count for every category. Files: `frontend/categories.html`, `frontend/css/categories.css`, `frontend/js/categories.js`, `backend/categories/create.php`, `backend/categories/read.php`, `backend/categories/update.php`, `backend/categories/delete.php`.

## Member 4 — Dashboard and Reports (Ibrahim)

Shows real statistics for the logged-in user: total, completed, in-progress and pending tasks, plus upcoming and overdue tasks. Files: `frontend/dashboard.html`, `frontend/css/dashboard.css`, `frontend/js/dashboard.js`, `backend/reports/dashboard_stats.php`.

## Member 5 — User Profile (Adham)

### What this part does

The Profile part lets a logged-in user view their account data (username and email), update their username and email, and change their password after confirming the current one.

### Files

- `frontend/profile.html` — the profile page with the account form and the change-password form.
- `frontend/css/profile.css` — styling for the profile page.
- `frontend/js/profile.js` — loads the current user data into the page and sends the update and change-password requests.
- `backend/profile/update.php` — returns the current user's data on GET and updates username/email on POST.
- `backend/profile/change_password.php` — verifies the old password and stores the new one hashed.

### How it works

1. When the profile page opens, `profile.js` requests the current data from `backend/profile/update.php`, and the username and email fields are filled automatically.
2. The user ID always comes from the PHP session created at login, never from a form field, so a user can only view and edit their own account.
3. On update, the backend validates the username and email format, checks that the email is not already used by another account, and saves the change with a prepared statement.
4. On password change, the backend checks the old password with `password_verify`, requires the new password to be at least 8 characters, and stores it with `password_hash`.
5. Invalid input returns a clear error message: 401 when not logged in, 403 for a wrong old password, and 422 for invalid data.

### Testing

This part was tested end to end on a local PHP server with PostgreSQL: register, login, view profile, update username/email, invalid email rejection, wrong old password rejection, password change, login with the new password, and access without a session. All tests passed.

## Member 6 — Database and Integration (Youssef)

PostgreSQL database `task_manager` with four related tables: `users`, `categories`, `tasks` and `reminders`. The connection uses PDO with prepared statements. Files: `backend/config/database.php`, `database/task_manager.sql`.
