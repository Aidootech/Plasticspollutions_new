# Preview PlasticPollutions with XAMPP

## Step 1: Start XAMPP
1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**

## Step 2: Link project to htdocs

Your project folder is:
`C:\Users\640 G7 WIN 11 PRO\OneDrive\Pictures\AKWESI`

**Option A — Copy (simplest)**  
Copy the entire `AKWESI` folder into:
`C:\xampp\htdocs\AKWESI`

**Option B — Symbolic link (keeps files in OneDrive)**  
Open **Command Prompt as Administrator** and run:
```cmd
mklink /J "C:\xampp\htdocs\AKWESI" "C:\Users\640 G7 WIN 11 PRO\OneDrive\Pictures\AKWESI"
```

## Step 3: Create the database
1. Open **http://localhost/phpmyadmin**
2. Click **Import**
3. Choose `sql/schema.sql` from the project folder (creates database `plastics_pollutions_DB`)
4. Click **Go**

If you already imported an older schema, also run `sql/migration.sql`.

## Step 4: Preview in browser
Open:
**http://localhost/AKWESI**

Or directly:
- Home: http://localhost/AKWESI/index.php
- Login: http://localhost/AKWESI/login.php

## Troubleshooting
| Problem | Fix |
|---------|-----|
| Page not found | Confirm Apache is running and folder is in `htdocs` |
| Database connection error | Check `config/database.php` — default XAMPP user is `root` with empty password |
| Images not showing | Ensure `Images/` folder and plastic images are inside the project |
| Upload fails | Check `uploads/profiles/` folder exists and is writable |
