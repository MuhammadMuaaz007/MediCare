# TROUBLESHOOTING GUIDE

Q1: "Fatal error: Call to undefined function mysqli_connect()"
───────────────────────────────────────────────────────────────
Cause: MySQLi extension not enabled
Solution:

1. Open C:\xampp\php\php.ini
2. Find line with ";extension=mysqli"
3. Remove the semicolon (;) to uncomment
4. Save file
5. Restart XAMPP

Q2: "Access denied for user 'root'@'localhost'"
────────────────────────────────────────────────
Cause: Wrong MySQL password or MySQL not running
Solution:

1. Check phpMyAdmin can open: http://localhost/phpmyadmin/
2. If not, MySQL is not running - start it in XAMPP
3. Check db.php has correct credentials (usually root with empty password)
4. Verify in phpMyAdmin: your login works there

Q3: "Table 'medicine_tracker.users' doesn't exist"
──────────────────────────────────────────────────
Cause: Database or tables not created
Solution:

1. Go to http://localhost/phpmyadmin/
2. Create database "medicine_tracker" if not exists
3. Select the database
4. Go to SQL tab
5. Paste entire schema.sql file content
6. Click Go

Q4: Notifications not appearing
────────────────────────────────
Cause: Multiple possible reasons
Solution:
A) Permission not granted:

- Click "Enable Notifications" button
- Grant permission when browser asks

B) Wrong time format:

- Use HH:MM in 24-hour format
- Example: 14:30 not 02:30 PM

C) Browser doesn't support:

- Use Chrome, Firefox, Edge (not IE)
- Check browser console for errors (F12)

D) Time mismatch:

- System checks every minute
- Time must match exactly (including minutes)
- Set medicine time to current time + 1 minute for testing

Q5: "Method Not Allowed" error after form submission
────────────────────────────────────────────────────
Cause: .htaccess configuration issue
Solution:

1. Remove or rename .htaccess file
2. Try again
3. If works, issue is with .htaccess settings
4. Check Apache mod_rewrite is enabled

Q6: Cannot login - "Invalid password" even with correct password
─────────────────────────────────────────────────────────────────
Cause: Password hashing issue or database corruption
Solution:

1. Delete the user from database (phpMyAdmin)
2. Create new account with same email
3. Try login again

Q7: Apache won't start in XAMPP
───────────────────────────────
Cause: Port 80 in use or Apache misconfiguration
Solution:

1. Close other applications using port 80
2. Check Windows Firewall isn't blocking Apache
3. Try changing port in xampp/apache/conf/httpd.conf
4. Restart XAMPP

Q8: Page shows blank or incomplete
──────────────────────────────────
Cause: PHP errors not displaying
Solution:

1. Check browser console (F12 → Console)
2. View page source (Right click → View Source)
3. Check XAMPP error logs in xampp/apache/logs/
4. Verify php.ini display_errors is On

Q9: Database keeps getting reset / Data disappears
───────────────────────────────────────────────────
Cause: Accidentally running schema.sql again
Solution:

1. Don't run schema.sql unless you want to reset
2. If needed, backup data before running schema
3. schema.sql includes "DROP TABLE IF EXISTS" which deletes data

Q10: CSS not loading / Page looks ugly
───────────────────────────────────────
Cause: CSS file path incorrect or cache issue
Solution:

1. Hard refresh: Ctrl+F5 or Cmd+Shift+R
2. Clear browser cache
3. Check file is at: medicine-reminder/assets/style.css
4. Check HTML link tag points to: ../assets/style.css

Q11: Admin panel won't let me login
──────────────────────────────────
Cause: Wrong password or browser issue
Solution:

1. Default admin password is: admin123
2. Check you entered correctly (case-sensitive)
3. Clear browser cache and try again
4. To change password, edit /admin/admin.php line 7

Q12: "Undefined index" warnings in browser console
───────────────────────────────────────────────────
Cause: PHP notices about missing array keys
Solution:

1. These are usually minor and don't break functionality
2. To hide, add to top of PHP files:
   error_reporting(E_ERROR | E_PARSE);
3. Or change in php.ini: error_reporting = E_ERROR

Q13: Session keeps expiring / Gets logged out randomly
──────────────────────────────────────────────────────
Cause: Browser closing session or PHP timeout
Solution:

1. Browser session ends when browser closes
2. To increase timeout, edit php.ini:
   session.gc_maxlifetime = 3600 (1 hour)
3. Check browser isn't clearing cookies

Q14: Medicine times show wrong after adding
────────────────────────────────────────────
Cause: Timezone difference or data truncation
Solution:

1. Verify time was saved correctly in phpMyAdmin
2. Check medicine_name text field isn't too long
3. Timezone shouldn't affect since using TIME field

# STILL HAVING ISSUES?

1. Check all logs:
   - Browser console (F12 → Console)
   - xampp/apache/logs/error.log
   - xampp/mysql/data/ for MySQL logs

2. Verify XAMPP:
   - Apache running? (Should say "Running")
   - MySQL running? (Should say "MySQL 5.7.x")
3. Test database connection:
   - Open http://localhost/phpmyadmin/
   - If loads, database is working
4. Test PHP:
   - Create test.php with: <?php phpinfo(); ?>
   - Navigate to it in browser
   - If shows PHP version, PHP is working

5. Triple-check paths:
   - Project in: C:\xampp\htdocs\medicine-reminder
   - Access at: http://localhost/medicine-reminder/
   - Never use file:// protocol

Need more help?

- Read README.md for detailed documentation
- Check QUICKSTART.txt for quick reference
- Review code comments in each PHP file
