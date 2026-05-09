# Deploying PharmaPOS to Hostinger

## What you have

- **`pharmapos-hostinger.zip`** in the project root — ready to upload (57 KB).
- All credentials already redacted; you fill them in on the server.

## 5-minute deployment

### 1. Create the database (hPanel)

1. Log in to **hPanel** → **Databases** → **MySQL Databases**.
2. Click **Create New Database**. Note these three values — Hostinger pre-pends your account ID:
   - Database name: e.g. `u123456_pharmapos`
   - Username: e.g. `u123456_pharma`
   - Password: pick a strong one
3. Once created, scroll down and confirm the user has **All Privileges** on that database.

### 2. Upload the files

1. **hPanel** → **Files** → **File Manager**.
2. Navigate to `public_html/` (deploy at the root) **or** create `public_html/pharmapos/` (deploy in a subfolder — both work, BASE_URL is auto-detected).
3. Click **Upload Files** (top right) → select `pharmapos-hostinger.zip` → upload.
4. Right-click the uploaded ZIP → **Extract**. Wait for the green confirmation, then delete the ZIP.

### 3. Edit `config.php`

In File Manager, open `config.php` and replace the four lines at the top with the credentials from step 1:

```php
define('DB_HOST',    'localhost');
define('DB_NAME',    'u123456_pharmapos');
define('DB_USER',    'u123456_pharma');
define('DB_PASS',    'YOUR_PASSWORD_HERE');
```

Save (`Ctrl+S` in the editor).

### 4. Import the schema

1. **hPanel** → **Databases** → **phpMyAdmin** for your DB.
2. Click the **Import** tab → **Choose File** → select `database.sql` (you can grab it from File Manager: right-click → Download, or upload from your local copy).
3. Click **Import** at the bottom. You should see ~15 tables created and seed data inserted.

> Once imported successfully, **delete `database.sql`** from the server via File Manager. The `.htaccess` already blocks `.sql` files but it's better not to ship them at all.

### 5. Enable SSL

**hPanel** → **Security** → **SSL** → activate the free Let's Encrypt certificate. Then enable **Force HTTPS** so all traffic is encrypted.

### 6. Sign in and harden

Visit your domain (e.g. `https://yourdomain.com/` or `https://yourdomain.com/pharmapos/`).

Log in with:

| Username | Role |
|----------|------|
| `admin` | Admin (1-day password expiry) |
| `pharma` | Pharmacist (3 days) |
| `cashier` | Cashier (5 days) |

Default password for all three: **`admin123`** — change them immediately:

1. Sign in as `admin`.
2. Go to **Users** → edit each demo account → set a real password and update name/email.
3. Either **delete the demo accounts you don't need**, or set their status to **Inactive**.

## What's already configured for you

- **`.htaccess` (root)** — blocks `config.php`, `*.sql`, `*.md`, dotfiles; sets HttpOnly cookies and disables error display in production.
- **`.htaccess` (assets/uploads)** — disables PHP execution inside the uploads folder. Even if a malicious file lands there, it can't run.
- **`BASE_URL`** auto-derives from `DOCUMENT_ROOT`, so the same code works whether you deploy at `public_html/` or `public_html/pharmapos/`.
- **Password expiry** is enforced on every login (admin 1d / pharmacist 3d / cashier 5d). Expired users are forced through `change-password.php` before getting a session.

## Troubleshooting

**"Database Error"** on first load → wrong credentials in `config.php`. Re-check **DB_NAME**, **DB_USER** (Hostinger prepends `u123456_`), and **DB_PASS**.

**Pages 404 or assets don't load** → likely a `BASE_URL` issue from a non-Apache server or unusual setup. Confirm `mod_rewrite` is enabled (it is by default on Hostinger). Open the Network tab in your browser and check what path failing requests are hitting.

**File uploads fail** → check `assets/uploads/products/` exists and is writable. If File Manager extracted oddly, recreate the folder and `chmod` it to 755 via the manager.

**HTTP 500 with no detail** → check `error_log` (next to `index.php`) via File Manager. The `.htaccess` disables in-browser errors but logs them.

## File structure on the server

```
public_html/(pharmapos/)
├── .htaccess              ← security rules
├── index.php              ← login
├── logout.php
├── change-password.php    ← forced expiry handler
├── config.php             ← ★ edit DB credentials here
├── includes/
│   └── layout.php
├── assets/
│   ├── css/style.css
│   ├── js/app.js
│   └── uploads/
│       ├── .htaccess      ← disables PHP exec in uploads
│       └── products/      ← runtime image storage
└── pages/
    ├── dashboard.php
    ├── pos.php
    ├── products.php
    ├── inventory.php
    ├── purchases.php
    ├── sales.php
    ├── customers.php
    ├── suppliers.php
    ├── prescriptions.php
    ├── reports.php
    ├── users.php
    └── settings.php
```
