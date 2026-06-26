# FitZone GMS — Gym Management System
### BCA Final Year Project | PHP + MySQL

---

## Features
- 🔐 Secure Login / Logout
- 🏠 Dashboard with live stats & charts
- 👥 Member Management (Add, Edit, View, Delete, Search)
- 📅 Attendance Tracking (Check-in / Check-out)
- 💰 Payments & Fee Collection
- 📋 Membership Plans Management
- 🏋️ Trainer Management
- 📊 Reports with Charts (Revenue, Plan Distribution, Expiring Members)

---

## Step-by-Step Setup

### STEP 1 — Install XAMPP
1. Download from **https://www.apachefriends.org**
2. Install it (keep defaults)
3. Open XAMPP Control Panel
4. Click **Start** next to **Apache**
5. Click **Start** next to **MySQL**

### STEP 2 — Copy Project Files
1. Extract this ZIP
2. Copy the `gym` folder into: `C:\xampp\htdocs\`
   - Final path: `C:\xampp\htdocs\gym\`

### STEP 3 — Create Database
1. Open browser → go to `http://localhost/phpmyadmin`
2. Click **New** (left sidebar)
3. Type database name: `gym_db` → click **Create**
4. Click on `gym_db` in the left sidebar
5. Click **Import** tab at the top
6. Click **Choose File** → select `gym/sql/gym_db.sql`
7. Click **Go** (bottom of page)
8. You should see "Import has been successfully finished"

### STEP 4 — Configure Database (if needed)
Open `gym/config/db.php` and update:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // your MySQL username
define('DB_PASS', '');        // your MySQL password (blank by default in XAMPP)
define('DB_NAME', 'gym_db');
```

### STEP 5 — Open the Website
Go to: **http://localhost/gym/login.php**

Login with:
- Username: `admin`
- Password: `admin123`

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| White page / errors | Make sure Apache & MySQL are running in XAMPP |
| DB connection failed | Check `config/db.php` credentials |
| Import failed | Make sure you selected the right SQL file |
| Page not found | Make sure folder is at `C:\xampp\htdocs\gym\` |

---

## File Structure
```
gym/
├── index.php              ← Dashboard
├── login.php              ← Login page
├── logout.php
├── config/
│   └── db.php             ← Database connection + helpers
├── includes/
│   ├── header.php         ← Layout header + sidebar
│   └── footer.php
├── pages/
│   ├── members.php        ← Members list
│   ├── add_member.php
│   ├── edit_member.php
│   ├── view_member.php
│   ├── delete_member.php
│   ├── attendance.php
│   ├── payments.php
│   ├── plans.php
│   ├── trainers.php
│   └── reports.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── sql/
    └── gym_db.sql         ← Database schema + sample data
```

---

*FitZone GMS — BCA Final Year Project*
