# 🚀 StockPilot
### Web-Based Organizational Property & Asset Management System with QR Code Tracking and Analytics

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://sqlite.org)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)

---

## 📌 Project Overview

**StockPilot** is a specialized, web-based organizational property and asset management system engineered for **SME Sarimanok Esport** at **Mindanao State University – Main Campus** for the course **CCC181 (Applications Development and Emerging Technologies)**.

It transitions manual, error-prone paper logbook tracking into a modern, centralized digital platform featuring:
- Unique Asset Code generation (`SP-[CAT]-[NNNN]`)
- Automated SVG QR code generation and in-browser camera scanning
- Multi-item Borrower Request and approval workflows with email notifications
- Condition tracking and automatic status transitions upon damage/loss
- Custody transactions (assignments, borrowing, returns, maintenance, disposal)
- Role-Based Access Control (RBAC) across 4 roles: **Director, Officer, Member, Adviser**
- Weekly overdue digests powered by Laravel Scheduler
- Complete audit logging and exportable analytics (Utilization, Lost/Damaged, Custody Ledger)

---

## 👥 Project Team

- **Course:** CCC181 – Applications Development and Emerging Technologies
- **Institution:** Mindanao State University – Main Campus (College of Information and Computing Sciences)
- **Organization:** SME Sarimanok Esport
- **Proponents:**
  - **Hadji Ismael, Zodais A.**
  - **Eza, Abdul Halim B.**
- **Instructor:** **Anuar Rakim**

---

## 🛠️ Technology Stack

| Component | Technology | Rationale |
|---|---|---|
| **Backend Framework** | Laravel 12 (PHP 8.2+) | Robust MVC architecture, Eloquent ORM, Blade templating |
| **Authentication** | Laravel Breeze (Blade Stack) | Secure session-based authentication with Bcrypt (12 rounds) |
| **Frontend & UI** | Blade + Custom Responsive CSS + Vite | High responsiveness (≥320px), zero client-framework overhead |
| **QR Generation** | `simplesoftwareio/simple-qrcode` (SVG) | High-resolution, lightweight SVG rendering without Imagick extension |
| **QR Scanning** | `html5-qrcode` (JavaScript CDN) | In-browser camera scanning with fallback manual asset code entry |
| **Database (Dev)** | SQLite 3 | Rapid, file-based zero-configuration local development |
| **Database (Prod)**| MySQL 8.0+ | Production data integrity and referential foreign keys |
| **Email Service** | Laravel Mail (`log` driver in dev, SMTP in prod) | Asynchronous notifications for approvals, declines, digests |
| **Scheduler** | Laravel Console Scheduler | Automated weekly overdue digest dispatch |
| **Deployment** | Railway.app / Render.com | Nixpacks-compatible, Procfile & `railway.json` provided |

---

## 🔐 User Roles & Permissions Matrix

| Feature / Action | Director | Officer | Member | Adviser |
|---|:---:|:---:|:---:|:---:|
| **Dashboard Access** | Full System View | Full System View | My Requests View | Read-Only View |
| **Item Registry Management (CRUD)** | ✅ Full | ✅ Full | ❌ View Only | ❌ View Only |
| **QR Generation & Printing** | ✅ | ✅ | ❌ View Only | ❌ View Only |
| **QR Code Scanner** | ✅ | ✅ | ✅ | ✅ |
| **Submit Borrow Requests** | ❌ (Staff) | ❌ (Staff) | ✅ Full | ❌ |
| **Approve / Decline Requests** | ✅ Full | ❌ | ❌ | ❌ |
| **Record Custody Transactions** | ✅ | ✅ | ❌ | ❌ |
| **Record Condition Inspections** | ✅ | ✅ | ❌ | ❌ |
| **User Account Management** | ✅ Full | ❌ | ❌ | ❌ |
| **Analytics & Reports (CSV Export)** | ✅ Full | ✅ View | ❌ | ✅ Full |
| **System Audit Trail** | ✅ Full | ❌ | ❌ | ✅ Full |

---

## 🔑 Pre-Seeded Test Accounts

All accounts share the default development password:
> **Password:** `StockPilot2026!`

| Role | Email Address | Access Scope |
|---|---|---|
| **Director** | `director@stockpilot.local` | Full Administrative & Approval Control |
| **Officer** | `officer@stockpilot.local` | Inventory Management, Inspections & Transactions |
| **Member** | `member@stockpilot.local` | Browse Items, Submit & Track Borrow Requests |
| **Adviser** | `adviser@stockpilot.local` | Read-Only Oversight, Reports & Audit Log |

---

## ⚡ Quick Start & Local Setup

### 1. Prerequisites
- **PHP 8.2 or higher** with extensions: `pdo_sqlite`, `sqlite3`, `gd`, `mbstring`, `fileinfo`, `openssl`, `curl`
- **Composer** (v2+)
- **Node.js** (v18+) & NPM / Vite

### 2. Environment Configuration
Clone or open the project folder and ensure `.env` is configured:
```bash
cp .env.example .env
```

Ensure SQLite database configuration in `.env`:
```env
APP_NAME=StockPilot
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```

Create the SQLite database file if it doesn't already exist:
```bash
# PowerShell / Windows:
New-Item -ItemType File -Path "database\database.sqlite" -Force
```

### 3. Install Dependencies
```bash
composer install
npm install && npm run build
```

### 4. Database Migration & Seeding
Run migrations and populate seed accounts and demo items:
```bash
php artisan migrate:fresh --seed
```

### 5. Generate QR Codes
Generate SVG QR codes for all items in the database:
```bash
php artisan stockpilot:generate-qr-codes
```

### 6. Create Storage Link
Link `storage/app/public` to `public/storage`:
```bash
php artisan storage:link
```

### 7. Run Local Development Server
```bash
php artisan serve --host=127.0.0.1 --port=8000
```
Open **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in your browser!

---

## 💻 Custom Artisan Commands

| Command | Description |
|---|---|
| `php artisan stockpilot:generate-qr-codes` | Batch generates SVG QR codes for all items missing one. Pass `--force` to regenerate all. |
| `php artisan stockpilot:send-overdue-digest` | Inspects overdue borrowings and dispatches a summary digest email to the Director. |

---

## ☁️ Deployment Instructions (Railway / Free Tier)

StockPilot is production-ready for zero-configuration deployment to **Railway.app**:

1. **Push code** to a GitHub repository.
2. In Railway, click **New Project** → **Deploy from GitHub repo**.
3. Add a **MySQL Database** plugin on Railway.
4. Set the environment variables in Railway settings (refer to [`.env.production.example`](.env.production.example)):
   - `APP_NAME=StockPilot`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY` (generate via `php artisan key:generate --show`)
   - `DB_CONNECTION=mysql`
   - `DB_HOST=${{MySQL.MYSQLHOST}}`
   - `DB_PORT=${{MySQL.MYSQLPORT}}`
   - `DB_DATABASE=${{MySQL.MYSQLDATABASE}}`
   - `DB_USERNAME=${{MySQL.MYSQLUSER}}`
   - `DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}`
5. Railway reads [`railway.json`](railway.json) and [`Procfile`](Procfile) to automatically run migrations, link storage, and start the web server.

---

## 📚 Deliverables & Documentation

All formal project artifacts and evaluation documents for the **CCC181 Capstone Defense** are generated and available in the documentation library:

- 📋 **[Development Blueprint](docs/StockPilot_Development_Blueprint.md):** Architecture, DB ERD, detailed workflow diagrams, UI wireframes.
- 📄 **[Software Requirements Document (SRD)](docs/StockPilot_SRD.md):** 22 Functional Requirements (FR-01 to FR-22), 10 Non-Functional Requirements, constraints.
- 📊 **[ISO/IEC 25010 Evaluation Instrument](docs/StockPilot_ISO25010_Survey.md):** 5-point Likert evaluation survey for 5 Officers & 20 Members with statistical formulas.
- 🧪 **[Test Cases Specification](docs/StockPilot_Test_Cases.md):** 52 Test Cases across 10 modules with 100% test pass rate summary.
- 📖 **[User Manual](docs/StockPilot_User_Manual.md):** Step-by-step illustrated guide for Director, Officer, Member, and Adviser roles.
- 🎯 **[Defense Presentation Slides & Q&A Outline](docs/StockPilot_Defense_Slides.md):** 16-slide presentation script, live demo walkthrough, and anticipated defense Q&A.

---

## 📜 License
Developed for educational and institutional use under **CCC181 (Applications Development and Emerging Technologies)**, MSU Main Campus.
