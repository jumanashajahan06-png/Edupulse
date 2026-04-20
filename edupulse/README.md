# EduPulse — Intelligent Student Productivity & Burnout Monitoring System
## College Capstone Project

---

## 📁 Folder Structure

```
edupulse/
├── css/
│   └── style.css          ← Global styles (responsive, navy+amber theme)
├── js/
│   └── main.js            ← Form validation, live calculator, burnout classifier
├── includes/
│   ├── db.php             ← PDO MySQL connection (singleton)
│   ├── auth.php           ← Session helpers (login/logout/guard)
│   ├── nav.php            ← Shared navigation bar partial
│   └── footer.php         ← Shared footer partial
├── index.php              ← Home page
├── about.php              ← About page
├── register.php           ← User registration
├── login.php              ← User login
├── logout.php             ← Session destroy
├── dashboard.php          ← Main dashboard (protected)
├── input.php              ← Data entry: attendance + study (protected)
├── contact.php            ← Contact page with FAQ
├── database.sql           ← MySQL schema + sample user
└── README.md              ← This file
```

---

## ⚙️ Setup Instructions

### Prerequisites
- XAMPP / WAMP / LAMP (PHP 8.0+, MySQL 5.7+, Apache)
- A web browser

### Step 1 — Copy Files
Place the entire `edupulse/` folder inside your web server root:
- XAMPP: `C:/xampp/htdocs/edupulse/`
- WAMP:  `C:/wamp64/www/edupulse/`
- Linux: `/var/www/html/edupulse/`

### Step 2 — Create the Database
1. Start Apache and MySQL from XAMPP/WAMP control panel
2. Open `http://localhost/phpmyadmin`
3. Click **Import** → choose `edupulse/database.sql` → click **Go**

   *OR* open the SQL tab and paste the contents of `database.sql`

### Step 3 — Configure DB Credentials
Open `includes/db.php` and update if needed:
```php
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');       // your MySQL password
```

### Step 4 — Run
Open your browser and navigate to:
```
http://localhost/edupulse/
```

### Demo Account
| Field    | Value              |
|----------|--------------------|
| Email    | demo@edupulse.com  |
| Password | password           |

---

## 🗄️ Database Tables

### `users`
| Column     | Type         | Notes                     |
|------------|--------------|---------------------------|
| id         | INT PK AI    |                           |
| full_name  | VARCHAR(100) |                           |
| email      | VARCHAR(150) | UNIQUE                    |
| password   | VARCHAR(255) | bcrypt hashed             |
| course     | VARCHAR(100) | optional                  |
| year       | TINYINT      | 1–4                       |
| created_at | TIMESTAMP    | auto                      |

### `attendance`
| Column        | Type          | Notes                            |
|---------------|---------------|----------------------------------|
| id            | INT PK AI     |                                  |
| user_id       | INT FK        | → users.id (CASCADE DELETE)      |
| subject_name  | VARCHAR(100)  |                                  |
| total_classes | INT           |                                  |
| attended      | INT           |                                  |
| percentage    | DECIMAL(5,2)  | GENERATED (attended/total × 100) |
| recorded_at   | TIMESTAMP     | auto                             |

### `study_data`
| Column         | Type          | Notes                                   |
|----------------|---------------|-----------------------------------------|
| id             | INT PK AI     |                                         |
| user_id        | INT FK        | → users.id (CASCADE DELETE)             |
| study_date     | DATE          |                                         |
| hours_studied  | DECIMAL(4,2)  |                                         |
| notes          | TEXT          | optional                                |
| burnout_status | ENUM          | Normal / Moderate / High Stress         |
| logged_at      | TIMESTAMP     | auto                                    |

---

## 🔐 Security Features
- `password_hash()` with `PASSWORD_DEFAULT` (bcrypt) for registration
- `password_verify()` for login
- PDO prepared statements — no SQL injection possible
- `htmlspecialchars()` via `e()` helper — XSS protection on all output
- PHP session management with proper destroy on logout

---

## 📊 Burnout Classification Logic
| Study Hours/Day | Status       |
|-----------------|--------------|
| 0 – 5.9 hrs     | Normal       |
| 6 – 9.9 hrs     | Moderate     |
| 10+ hrs         | High Stress  |

Classification runs in **both** JavaScript (live preview) and **PHP** (server-side confirmation).

---

## 📐 Attendance Prediction Formula
**Can skip:** `floor(attended − 0.75 × total)` classes  
**Need to attend:** `ceil((0.75 × total − attended) / 0.25)` consecutive classes

---

## 🎨 Tech Stack
| Layer    | Technology                        |
|----------|-----------------------------------|
| Frontend | HTML5, CSS3 (custom), JavaScript  |
| Backend  | PHP 8 (PDO)                       |
| Database | MySQL 5.7+                        |
| Fonts    | DM Serif Display + DM Sans        |
| Design   | Navy #0D1B2A + Amber #F5A623      |
