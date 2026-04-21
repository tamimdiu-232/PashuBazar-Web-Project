# PashuBazar — Livestock Buying & Selling Platform
## Qurbani Special | পশু বাজার

A complete PHP + MySQL web application for buying and selling livestock online, built specifically for the Qurbani season in Bangladesh.

---

## 📁 FOLDER STRUCTURE

```
pashubazar/
├── index.php                  ← Home page
├── database.sql               ← SQL database schema + sample data
├── README.md                  ← This file
│
├── includes/
│   ├── config.php             ← DB connection, helper functions, session start
│   ├── header.php             ← Navbar + HTML <head>
│   └── footer.php             ← Footer + Bootstrap JS
│
├── pages/
│   ├── login.php              ← Login form + authentication
│   ├── register.php           ← Registration (buyer/seller)
│   ├── logout.php             ← Destroys session
│   ├── listings.php           ← Browse + filter all livestock
│   └── livestock_detail.php   ← Full detail view + purchase request
│
├── buyer/
│   └── dashboard.php          ← Buyer: view requests, browse animals
│
├── seller/
│   ├── dashboard.php          ← Seller: manage listings + view requests
│   ├── add_livestock.php      ← Add new animal listing
│   ├── edit_livestock.php     ← Edit existing listing
│   └── delete_livestock.php   ← Delete a listing
│
├── admin/
│   └── dashboard.php          ← Admin: approve/delete listings, manage users
│
└── assets/
    ├── css/
    │   └── style.css          ← All custom styles
    ├── js/
    │   └── main.js            ← Frontend validation, previews, animations
    └── images/
        ├── placeholder.php    ← SVG fallback image
        └── uploads/           ← User-uploaded animal images
            └── .htaccess      ← Blocks PHP execution in uploads folder
```

---

## 🚀 SETUP INSTRUCTIONS (XAMPP)

### Step 1 — Install XAMPP
Download and install XAMPP from https://www.apachefriends.org/
Start **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 2 — Copy Project Files
Copy the entire `pashubazar/` folder into:
```
C:\xampp\htdocs\pashubazar\        (Windows)
/opt/lampp/htdocs/pashubazar/      (Linux)
/Applications/XAMPP/htdocs/pashubazar/  (macOS)
```

### Step 3 — Create the Database
1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click **"New"** in the left sidebar
3. Name it `pashubazar` and click **Create**
4. Click the `pashubazar` database → click the **SQL** tab
5. Open `database.sql` from the project folder
6. Paste all the SQL contents into the box → click **Go**

   *(Alternative: Use phpMyAdmin's Import tab to import the .sql file directly)*

### Step 4 — Configure Database Connection
Open `includes/config.php` and verify these settings match your XAMPP:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // default XAMPP username
define('DB_PASS', '');         // default XAMPP password (empty)
define('DB_NAME', 'pashubazar');
```

### Step 5 — Set Upload Folder Permissions
Make sure the uploads directory is writable:
- **Windows**: Usually works by default in XAMPP
- **Linux/macOS**: Run in terminal:
  ```bash
  chmod 755 /opt/lampp/htdocs/pashubazar/assets/images/uploads/
  ```

### Step 6 — Open in Browser
Visit: **http://localhost/pashubazar/**

---

## 🔐 DEFAULT LOGIN CREDENTIALS

| Role   | Email                      | Password   |
|--------|----------------------------|------------|
| Admin  | admin@pashubazar.com       | password   |
| Seller | seller@pashubazar.com      | password   |
| Buyer  | buyer@pashubazar.com       | password   |

> **Important:** Change these passwords after setup!

---

## 🗄️ DATABASE TABLES

### `users`
| Column     | Type         | Description                        |
|------------|-------------|-------------------------------------|
| id         | INT PK AI   | Unique user ID                     |
| name       | VARCHAR(100)| Full name                          |
| email      | VARCHAR(150)| Email (unique, used for login)     |
| password   | VARCHAR(255)| Bcrypt hashed password             |
| role       | ENUM        | 'admin', 'seller', or 'buyer'      |
| is_blocked | TINYINT     | 0 = active, 1 = blocked            |
| phone      | VARCHAR(20) | Optional phone number              |
| created_at | DATETIME    | Registration timestamp             |

### `livestock`
| Column      | Type         | Description                        |
|-------------|-------------|-------------------------------------|
| id          | INT PK AI   | Unique listing ID                  |
| seller_id   | INT FK      | References users.id                |
| name        | VARCHAR(150)| Animal display name                |
| type        | ENUM        | cow/goat/sheep/camel/buffalo/other |
| price       | DECIMAL     | Price in BDT (Taka)                |
| weight      | DECIMAL     | Weight in kilograms                |
| age         | INT         | Age in months                      |
| description | TEXT        | Optional detailed description      |
| image       | VARCHAR(255)| Uploaded filename or 'default.jpg' |
| location    | VARCHAR(200)| City/area where animal is located  |
| status      | ENUM        | pending/approved/sold/rejected     |
| created_at  | DATETIME    | Listing creation timestamp         |

### `requests`
| Column       | Type       | Description                         |
|--------------|-----------|--------------------------------------|
| id           | INT PK AI | Unique request ID                   |
| buyer_id     | INT FK    | References users.id                 |
| livestock_id | INT FK    | References livestock.id             |
| message      | TEXT      | Optional message from buyer         |
| status       | ENUM      | pending/accepted/rejected/completed |
| created_at   | DATETIME  | Request timestamp                   |

---

## 🔑 HOW EACH PART WORKS

### Authentication (`pages/login.php`, `pages/register.php`)
- Registration hashes passwords with PHP's `password_hash()` (bcrypt)
- Login verifies with `password_verify()`
- Sessions store `user_id`, `name`, `email`, `role`
- `requireRole()` helper redirects unauthorized users

### Listing Flow
1. Seller adds animal → status = **'pending'**
2. Admin reviews → approves or rejects
3. Approved listings appear on Browse page
4. Buyer sends request → seller accepts/rejects
5. Admin can monitor all transactions

### Image Uploads
- Images stored in `assets/images/uploads/`
- Filename: `animal_{timestamp}_{random}.{ext}`
- Validated: JPG/PNG/GIF/WebP only, max 3MB
- `.htaccess` prevents PHP execution in uploads folder

### Security Features
- Passwords hashed with bcrypt
- All user input sanitized with `htmlspecialchars()`
- Prepared statements (parameterized queries) prevent SQL injection
- Session-based role access control
- Admin cannot be deleted/blocked

---

## 🛠️ TECHNOLOGIES USED

| Layer     | Technology          |
|-----------|---------------------|
| Frontend  | HTML5, CSS3, Bootstrap 5, Vanilla JS |
| Backend   | PHP 8+ (no framework) |
| Database  | MySQL 5.7+ / MariaDB |
| Server    | Apache (XAMPP)      |
| Icons     | Bootstrap Icons     |
| Fonts     | Google Fonts (Hind Siliguri) |

---

## 📋 FEATURE CHECKLIST

- [x] User registration with role selection (Buyer/Seller)
- [x] Secure login with bcrypt password hashing
- [x] Session management and logout
- [x] Seller: Add / Edit / Delete livestock listings
- [x] Seller: View and respond to purchase requests
- [x] Buyer: Browse all approved listings
- [x] Buyer: Search & filter (type, location, price, weight)
- [x] Buyer: Send purchase request with message
- [x] Buyer: Track request status
- [x] Admin: Dashboard with full statistics
- [x] Admin: Approve / Reject listings
- [x] Admin: Block / Unblock / Delete users
- [x] Admin: Monitor all requests
- [x] Image upload with preview
- [x] Responsive Bootstrap 5 design
- [x] SQL injection prevention (prepared statements)
- [x] XSS prevention (htmlspecialchars)
- [x] Form validation (frontend + backend)
- [x] Flash messages (success/error)
- [x] Breadcrumb navigation
- [x] Empty states with helpful prompts

---

*Built for Eid ul-Adha — পশু বাজার | Bangladesh*
