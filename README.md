# 📋 دليل تشغيل مشروع Personal Task Manager على أي جهاز

عشان المشروع يشتغل معاك صح من أول مرة من غير أي أخطاء، امشي على الخطوات دي بالترتيب بالظبط:

---

## 🛠️ أولاً: البرامج اللي لازم تكون متسطبة عندك

1. برنامج **XAMPP** (عشان يشغل السيرفر المحلي Apache و PHP).
2. برنامج **PostgreSQL** (قاعدة البيانات).
   > **مهم جداً:** وإنت بتسطب PostgreSQL هيطلب منك تعمل باسورد للمستخدم الرئيسي (`postgres`)، **احفظ الباسورد ده كويس جداً** عشان هنحتاجه في الخطوات الجاية.

---

## 📁 ثانياً: مكان وضع ملفات المشروع

1. خد مجلد المشروع (`personal task manager project wep`) وحطه جوه مجلد `htdocs` اللي جوه مكان تسطيب XAMPP.
2. المسار النهائي لازم يكون بالشكل ده:
   ```text
   C:\xampp\htdocs\personal task manager project wep
   ```

## ⚙️ ثالثاً: تفعيل مكتبة PostgreSQL في برنامج XAMPP (خطوة أساسية!)
افتراضياً، XAMPP بيكون قافل الاتصال بـ PostgreSQL، وعشان تفتحه:
1. افتح برنامج **XAMPP Control Panel**.
2. جنب كلمة **Apache** دوس على زرار **Config**، واختار **`PHP (php.ini)`**.
3. هيفتحلك ملف نصي، دوس **`Ctrl + F`** وابحث عن كلمة `pgsql`.
4. هتلاقي السطرين دول وقدام كل واحد فيهم علامة فاصلة منقوطة (`;`):
امسح الفاصله المنقوطه من 2 دول بس 
   ;extension=pdo_pgsql
   ;extension=pgsql

   ## 🗄️ رابعاً: إنشاء قاعدة البيانات والجداول في PostgreSQL (خطوة بخطوة)

امشي على الخطوات دي بالترتيب جوه شاشة **SQL Shell (psql)** عشان تعمل نفس قاعدة البيانات والجداول بتاعة المشروع بالظبط:

### 1. فتح شاشة الأوامر وتسجيل الدخول
1. افتح قائمة **Start** في الويندوز، وابحث عن برنامج **`SQL Shell (psql)`** وافتحه.
2. أول ما يفتح، هيسألك 4 أسئلة افتراضية (`Server` و `Database` و `Port` و `Username`)، دوس **Enter** فيهم كلهم عشان يقبل القيم الافتراضية لحد ما يوصلك للسطر ده:
   ```text
   Password for user postgres:
   ```
3. اكتب الباسورد اللي إنت عملته وقت تسطيب برنامج PostgreSQL ودوس **Enter**.
   *(ملحوظة: الحروف مش بتظهر على الشاشة وإنت بتكتب الباسورد لأسباب أمنية، اكتبها عادي ودوس Enter).*

### 2. إنشاء قاعدة البيانات (`task_manager`)
بعد ما يظهرلك علامة `postgres=#`، اكتب الأمر ده لإنشاء قاعدة البيانات ودوس **Enter** (لازم الفاصلة المنقوطة `;` في الآخر):
```sql
CREATE DATABASE task_manager;
```
*(لو ظهرتلك كلمة `CREATE DATABASE` يبقى تمام).*

### 3. الدخول جوه قاعدة البيانات
اكتب الأمر ده عشان تتنقل من قاعدة البيانات الافتراضية لقاعدة البيانات الجديدة ودوس **Enter**:
```sql
\c task_manager
```
*(هتلاحظ إن السطر اتغير وبقى `task_manager=#`، وده معناه إنك بقيت جواها بالفعل).*

### 4. إنشاء الجداول (`users` و `tasks`)
انسخ الكود ده كله مرة واحدة وحطه في الشاشة السوداء ودوس **Enter** عشان يعملك الجدولين الأساسيين للمشروع:

```sql
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tasks (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    status VARCHAR(20) DEFAULT 'pending',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 5. التأكد إن الجداول اتعملت بنجاح
اكتب الأمر ده في الشاشة السوداء ودوس **Enter**:
```sql
\dt
```
لو ظهرلك في الجدول أسماء **`users`** و **`tasks`**، يبقى إنت كده خلصت تجهيز قاعدة البيانات بنجاح 100%!
---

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

## Project Overview

Personal Task Manager is a web application that helps a user organize daily work. After creating an account and logging in, the user can add tasks with a title, description, due date, priority and status, organize tasks into categories, see dashboard statistics, and update their profile name, email and password.

## Team Members

- Member 1 — Authentication: Basil
- Member 2 — Task Management: Mohamed Abbas
- Member 3 — Categories: Menna
- Member 4 — Dashboard and Reports: Ibrahim
- Member 5 — User Profile: Adham
- Member 6 — Database and Integration: Youssef

## Member 1 — Authentication (Basil)

Registration hashes the password before saving it, login verifies it and stores the user id in the session, logout clears and destroys the session, and the middleware blocks protected pages for guests. Files: `frontend/index.html`, `frontend/register.html`, `backend/auth/register.php`, `backend/auth/login.php`, `backend/auth/logout.php`, `backend/auth/check_session.php`, `backend/middleware/auth.php`.

## Member 2 — Task Management (Mohamed Abbas)

Full task CRUD: create, read, update and delete. Each task belongs to the logged-in user and has a title, description, due date, priority (Low, Medium, High) and status (Pending, In Progress, Completed), and can be linked to a category. Files: `frontend/tasks.html`, `frontend/add-task.html`, `frontend/css/tasks.css`, `frontend/js/tasks.js`, `backend/tasks/create.php`, `backend/tasks/read.php`, `backend/tasks/update.php`, `backend/tasks/delete.php`.

## Member 3 — Categories (Menna)

Full category CRUD for the logged-in user, with duplicate-name checks and a task count for every category. Files: `frontend/categories.html`, `frontend/css/categories.css`, `frontend/js/categories.js`, `backend/categories/create.php`, `backend/categories/read.php`, `backend/categories/update.php`, `backend/categories/delete.php`.

## Member 4 — Dashboard and Reports (Ibrahim)

Shows real statistics for the logged-in user: total, completed, in-progress and pending tasks, plus upcoming and overdue tasks. Files: `frontend/dashboard.html`, `frontend/css/dashboard.css`, `frontend/js/dashboard.js`, `backend/reports/dashboard_stats.php`.

## Member 6 — Database and Integration (Youssef)

PostgreSQL database `task_manager` with four related tables: `users`, `categories`, `tasks` and `reminders`. The connection uses PDO with prepared statements. Files: `backend/config/database.php`, `database/task_manager.sql`.
