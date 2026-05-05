# Task Logger

A full-stack task management app — React + Vite frontend, PHP REST API, MySQL database.

---

## Stack

| Layer    | Tech                      |
|----------|---------------------------|
| Frontend | React 18 + Vite 5         |
| API      | PHP 8+ (plain or Apache)  |
| Database | MySQL 8+                  |

---

## Quick Start

### 1. Database

```bash
mysql -u root -p < backend/schema.sql
```

Edit `backend/db.php` to set your MySQL credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'task_logger');
define('DB_USER', 'root');
define('DB_PASS', '');
```

---

### 2. PHP Backend

**Option A — PHP built-in server (dev)**

```bash
cd backend
php -S localhost:8000
```

**Option B — Apache / LAMP**

Point a virtual host at the `backend/` folder. The `.htaccess` handles routing.

---

### 3. Frontend

```bash
cd frontend
npm install
npm run dev
```

Open http://localhost:5173

The Vite dev server proxies `/api/*` → `http://localhost:8000/*` so CORS is handled automatically.

---

## API Reference

| Method | Path           | Body                              | Description       |
|--------|----------------|-----------------------------------|-------------------|
| GET    | /tasks         | —                                 | List all tasks    |
| POST   | /tasks         | `{title, description?, priority?}`| Create a task     |
| PUT    | /tasks/{id}    | `{completed?, title?, priority?}` | Update a task     |
| DELETE | /tasks/{id}    | —                                 | Delete a task     |

Priority values: `low` | `medium` | `high`

---

## Production Build

```bash
cd frontend
npm run build   # outputs to frontend/dist/
```

Serve `dist/` as static files and point the API requests to your PHP server.
