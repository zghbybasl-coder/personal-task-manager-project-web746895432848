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