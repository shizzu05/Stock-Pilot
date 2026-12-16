# Render + TiDB Cloud Starter Deployment Guide (`$0/month`, No Credit Card)

This guide deploys **StockPilot** directly from your GitHub repository (`shizzu05/Stock-Pilot`) using **Render (Free Docker Web Service)** and **TiDB Cloud Starter (Free MySQL-compatible cloud DB)** — keeping your proposed stack (**PHP 8.2 + Laravel 12 + HTML/CSS/JS + MySQL + HTTPS**) intact at `$0/month`.

---

## Step 1: Create Free MySQL-Compatible Database on TiDB Cloud

1. Sign up (free, no credit card) at **https://tidbcloud.com/**.
2. Click **Create Cluster** → choose **Starter** (`$0`, Serverless, AWS region closest to Philippines such as Singapore `ap-southeast-1`).
3. Once ready, click **Connect**:
   - Click **Generate Password** (copy and save it).
   - Create/note the database name (you can create database `stockpilot` in **SQL Editor**: `CREATE DATABASE IF NOT EXISTS stockpilot;`).
   - Copy your connection details:
     - `DB_HOST` (e.g., `gateway01.ap-southeast-1.prod.aws.tidbcloud.com`)
     - `DB_PORT` = `4000`
     - `DB_DATABASE` = `stockpilot`
     - `DB_USERNAME` (looks like `xxxxxxxxx.root`)
     - `DB_PASSWORD`

---

## Step 2: Deploy Web Service on Render (From GitHub)

1. Sign up/log in at **https://render.com/** with your **GitHub** account.
2. Click **New +** → **Blueprint** (or **Web Service**):
   - Connect your repository: **`shizzu05/Stock-Pilot`**.
   - Render automatically detects **`render.yaml`** and **`Dockerfile`** (PHP 8.2 + Apache + Laravel extensions).
   - Choose the **Free** instance plan.
3. Add the Environment Variables in Render:
   - `APP_KEY` → run `C:\php_portable\php.exe artisan key:generate --show` locally and paste the `base64:...` output
   - `APP_URL` → your Render URL once created (e.g., `https://stockpilot.onrender.com`)
   - `DB_HOST` → your TiDB Cloud host
   - `DB_PORT` → `4000`
   - `DB_DATABASE` → `stockpilot`
   - `DB_USERNAME` → your TiDB username
   - `DB_PASSWORD` → your TiDB password
   - `MYSQL_ATTR_SSL_CA` → `/etc/ssl/certs/ca-certificates.crt` *(already set in `render.yaml`)*
   - `SEED_ON_BOOT` → `true` *(seeds the 4 default accounts + 11 sample items on first boot only; change to `false` later)*
   - `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` → Mailtrap or Gmail SMTP
4. Click **Deploy**.
   - On startup, `docker/start.sh` automatically links storage, runs `php artisan migrate --force`, seeds empty DB (`SEED_ON_BOOT=true`), generates all QR SVG files (`stockpilot:generate-qr-codes`), caches routes/views, and starts Apache over HTTPS!

---

## Step 3: Verify Deployment & Notes for Free Tier

- Open `https://<your-service>.onrender.com/login` and test Director login (`director@stockpilot.local` / `StockPilot2026!`).
- Open `https://<your-service>.onrender.com/scan` on a mobile phone — camera scanning works automatically because Render serves HTTPS!
- **Free Tier Note:** Render Free web services spin down after 15 minutes of inactivity (~30–60s first-load wake-up). `docker/start.sh` automatically runs `stockpilot:generate-qr-codes` on wake-up so QR tags stay available on ephemeral container storage.
- **Weekly Overdue Digest Cron (Optional Free External Pinger):** If you want scheduled Monday digests without a Render paid Cron Job, either run `php artisan stockpilot:send-overdue-digest` manually via Render Shell or keep a free uptime/cron trigger.
