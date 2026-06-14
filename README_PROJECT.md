# BabyCare Web — Full Website (Project README)

This folder contains a complete baby products demo website using HTML/CSS/JS (jQuery) for the frontend and PHP + MySQL for the backend. It supports both a static demo mode and a full PHP-backed mode. A Docker Compose setup is included for convenience.

Quick static demo (no PHP required)
1. Serve the folder using a static server (Python example):

```bash
cd "c:\Users\ilaki\OneDrive\Desktop\BabyCareWeb"
python -m http.server 8003
```

2. Open `http://localhost:8003/index.html`.

Full PHP + MySQL mode (recommended)

Option A — Local PHP + MySQL

1. Create the database and import the schema:

```sql
-- in MySQL CLI or Workbench
CREATE DATABASE IF NOT EXISTS babycare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE babycare;
SOURCE setup.sql;
```

2. Edit `db.php` and set your MySQL credentials (host, user, pass).

3. Start a PHP built-in server from the project folder. You can use system PHP or the portable helper script:

```powershell
cd "c:\Users\ilaki\OneDrive\Desktop\BabyCareWeb"
php -S localhost:8000
# or if using bundled portable binary via helper script
.\start-php-elevated.ps1
# to use a different port:
.\start-php-elevated.ps1 -Port 9000
```

4. Visit `http://localhost:8000/index.html` (or the port you selected).

Option B — Docker (one-command)

This option runs Apache+PHP and MySQL using Docker Compose. Requires Docker Desktop or similar.

1. Create a `.env` file in the project root (or edit the values below):

```env
MYSQL_ROOT_PASSWORD=secret
MYSQL_DATABASE=babycare
MYSQL_USER=baby
MYSQL_PASSWORD=baby
APACHE_HOST_PORT=8080
```

2. Start the stack:

```bash
docker compose up -d
```

3. The `setup.sql` file is mounted into the MySQL container init directory and will be executed automatically on first startup (when the DB volume is empty). If you need to import manually, run:

```bash
docker exec -i $(docker compose ps -q db) mysql -u root -p$MYSQL_ROOT_PASSWORD $MYSQL_DATABASE < setup.sql
```

4. Open `http://localhost:8080/index.html`.

Files of interest
- `index.html`, `products.html`, `product.html`, `checkout.html`
- `login.php`, `admin-dashboard.php` — admin pages
- `api-products.php` — product API
- `order.php` — order submission
- `db.php` — DB connection (edit credentials)
- `products.json` — static product feed fallback
- `setup.sql` — DB schema and sample data
- `docker-compose.yml` — Docker Compose stack (Apache+PHP, MySQL)
 - `phpMyAdmin` accessible on port `8081` when running via Docker Compose (`http://localhost:8081`). Use credentials `root` / `secret` or the `baby` user configured in the compose file.

Admin credentials (demo)
- Username: `admin`
- Password: `admin123`

Notes & Troubleshooting
- If the PHP built-in server can't bind to a port, try running the terminal as Administrator, change port, or use Docker.
- The frontend falls back to `products.json` when `api-products.php` can't be reached, and simulates orders in demo mode.

Helper scripts
- `start-php-elevated.ps1`: Launches the bundled `php.exe` as Administrator and starts the PHP built-in server on `127.0.0.1:8000` by default. You can optionally pass `-Port 9000` or another port.
- `start-docker.ps1`: Starts the Docker Compose stack and prints service URLs (requires Docker installed).
- `wait-for-mysql.ps1`: Waits for MySQL TCP port to accept connections (used by `start-docker.ps1`).
- `import-setup.php` / `import-setup.ps1`: Import `setup.sql` into a MySQL server without needing the `mysql` client. Usage examples below.
- `health.php`: HTTP health endpoint that returns JSON with DB connectivity and product count. Visit `/health.php` on your web server.

Auto-open behavior
When you run `start-docker.ps1` it will bring the stack up, wait for MySQL to become ready (up to 120s), then automatically open the site at `http://localhost:8080/index.html` and phpMyAdmin at `http://localhost:8081` in your default browser.

Import examples (non-Docker MySQL)
Using bundled PHP (portable):
```powershell
cd "C:\Users\ilaki\OneDrive\Desktop\BabyCareWeb"
.\import-setup.ps1 -Host 127.0.0.1 -User root -Password "" -Database babycare -File .\setup.sql
```

Using system PHP:
```powershell
cd "C:\Users\ilaki\OneDrive\Desktop\BabyCareWeb"
php import-setup.php 127.0.0.1 root "" babycare setup.sql
```

Health endpoint
```text
http://localhost:8080/health.php
```

Next improvements I can implement
- Product search and filters
- Quantity selectors and cart persistence on server
- User accounts and order history
- Email notifications on orders

Tell me which next improvements you want and I will implement them.