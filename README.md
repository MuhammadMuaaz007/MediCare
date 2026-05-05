# Medicine Reminder Web Application

## Installation & Setup Instructions

### Prerequisites

- XAMPP (or any local PHP server with MySQL)
- Web browser with Notification API support
- Basic knowledge of PHP and MySQL

---

## STEP-BY-STEP SETUP

### 1. Extract Project Files

```
Extract the project folder to: C:\xampp\htdocs\medicine-reminder
(or your equivalent XAMPP htdocs directory)
```

### 2. Start XAMPP Services

- Open XAMPP Control Panel
- Start **Apache** and **MySQL** services

### 3. Create Database

**Option A: Using phpMyAdmin (Easiest)**

1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. Enter database name: `medicine_tracker`
4. Click **"Create"**
5. Click on the new database
6. Go to **"SQL"** tab
7. Copy and paste the contents of `schema.sql` file
8. Click **"Go"** to execute

**Option B: Using MySQL Command Line**

```bash
mysql -u root -p < schema.sql
```

(Leave password blank if using XAMPP default)

### 4. Verify Database Tables

In phpMyAdmin:

1. Select `medicine_tracker` database
2. You should see two tables:
   - `users`
   - `medicines`

---

## DEFAULT LOGIN CREDENTIALS

### Admin Panel

- **URL**: `http://localhost/medicine-reminder/admin/admin.php`
- **Password**: `admin123`
- _(Can be changed in /admin/admin.php line ~7)_

### User Registration

- Create a new account at: `http://localhost/medicine-reminder/auth/register.php`

---

## ACCESSING THE APPLICATION

1. **Home Page**

   ```
   http://localhost/medicine-reminder/
   ```

2. **Register New User**

   ```
   http://localhost/medicine-reminder/auth/register.php
   ```

3. **Login**

   ```
   http://localhost/medicine-reminder/auth/login.php
   ```

4. **Admin Panel**
   ```
   http://localhost/medicine-reminder/admin/admin.php
   ```

---

## FEATURES WALKTHROUGH

### 1. User Registration

- Go to registration page
- Enter Name, Email, Password
- Password must be at least 6 characters
- Email must be unique (no duplicates)

### 2. User Login

- Use registered email and password
- Redirects to user dashboard when successful

### 3. Dashboard

- View all your medicines
- Add new medicines
- Delete medicines

### 4. Add Medicine

- Enter medicine name (e.g., "Aspirin", "Vitamin D")
- Enter time in HH:MM format (24-hour) (e.g., "08:00" for 8 AM)
- Add optional notes
- Click "Add Medicine"

### 5. Medicine Reminders

- Click **"Enable Notifications"** button on dashboard
- Browser will ask for permission
- Grant permission
- System checks every minute
- When time matches, you'll see:
  - Browser notification
  - Sound alert (beep sound)
  - Notification shows medicine name

### 6. Admin Panel

- Access at: `http://localhost/medicine-reminder/admin/admin.php`
- Enter admin password: `admin123`
- View all users and medicines
- Delete users and medicines as needed

---

## FILE STRUCTURE

```
medicine-reminder/
├── index.php                    (Home page)
├── config/
│   └── db.php                  (Database connection)
├── auth/
│   ├── register.php            (User registration)
│   ├── login.php               (User login)
│   └── logout.php              (User logout)
├── dashboard/
│   ├── index.php               (Main dashboard)
│   ├── add_medicine.php        (Add medicine form)
│   └── delete_medicine.php     (Delete medicine)
├── admin/
│   └── admin.php               (Admin panel)
├── assets/
│   ├── style.css               (Styling)
│   └── notifications.js        (Notification system)
├── schema.sql                  (Database schema)
└── README.md                   (This file)
```

---

## TROUBLESHOOTING

### Issue: "Connection failed" error

**Solution:**

- Check if MySQL is running in XAMPP
- Verify database name matches in `config/db.php`
- Ensure you're using correct credentials (default: user=root, password=empty)

### Issue: Page not found (404)

**Solution:**

- Verify project is in XAMPP htdocs folder
- Check folder name matches URL
- Restart Apache server

### Issue: Notifications not showing

**Solution:**

- Click "Enable Notifications" button on dashboard
- Grant browser permission when prompted
- Check notification settings in your browser
- Some browsers require HTTPS for persistent notifications (localhost works)

### Issue: Database tables not created

**Solution:**

- Go to phpMyAdmin
- Select the database
- Go to SQL tab
- Paste contents of `schema.sql`
- Click Go

### Issue: Medicine time not matching

**Solution:**

- Ensure time is in 24-hour format (HH:MM)
- Current time must match exactly (including minutes)
- Check browser console for errors (F12 → Console)

---

## SECURITY NOTES

This is a beginner-level educational project. For production:

- Use prepared statements (using `mysqli_prepare()`)
- Add CSRF token validation
- Use HTTPS
- Add input sanitization
- Never hardcode admin passwords
- Add user activity logging
- Implement rate limiting for login attempts

---

## CUSTOMIZATION

### Change Admin Password

Edit `/admin/admin.php` line ~7:

```php
$admin_password = 'your_new_password';
```

### Change Notification Sound

Edit `/assets/notifications.js` to modify tone frequency (line ~76):

```javascript
oscillator.frequency.value = 800; // Change this value
```

### Change Database Credentials

Edit `/config/db.php`:

```php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'medicine_tracker';
```

---

## BROWSER COMPATIBILITY

✓ Chrome 20+
✓ Firefox 31+
✓ Safari 7+
✓ Edge 14+
✗ Internet Explorer (not supported)

---

## SUPPORT

For issues or questions:

1. Check the Troubleshooting section
2. Check browser console (F12 → Console)
3. Check phpMyAdmin database structure
4. Verify XAMPP services are running

---

**Happy coding! This is a great learning project for beginners.** 🎉
