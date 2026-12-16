# Alwaysdata Free Plan Deployment Guide (StockPilot)

This guide deploys **StockPilot** with **100% of its proposed stack intact** (**PHP 8.2 + Laravel 12 + HTML/CSS/JS + MySQL + HTTPS + Cron**) on **Alwaysdata's €0/forever Free Plan** (no credit card required).

> Because pre-compiled Vite frontend assets (`public/build/`) are included in the repository, you do **not** need to run `npm install` or `npm run build` inside Alwaysdata's 256 MB RAM environment.

---

## Step 1: Push `stockpilot/` to GitHub

From inside `s:\projects\Capstone\Capstone paper\fiexd\REVISED\CCC181\stockpilot`:

```powershell
git branch -M main
git remote add origin https://github.com/<YOUR_GITHUB_USERNAME>/stockpilot.git
git push -u origin main
```

*(Never upload `.env` — `.gitignore` excludes `.env`, `/vendor`, `/node_modules`, `/public/storage`, and `database/*.sqlite*`.)*

---

## Step 2: Create Free Alwaysdata Account & Provision MySQL

1. Register a free account at **https://www.alwaysdata.com/** (choose the **Free 1 GB** plan and pick an account name, e.g., `sarimanok-stockpilot`, giving you `https://sarimanok-stockpilot.alwaysdata.net`).
2. In the Alwaysdata Admin Panel:
   - **Environment → PHP:** Set default PHP version to **8.2** (or **8.3**).
   - **Databases → MySQL:**
     - Note your MySQL host (e.g., `mysql-<account>.alwaysdata.net`).
     - Create a database named `<account>_stockpilot` and assign a MySQL user + password.
   - **Remote access → SSH:** Enable password/key login for `<account>` at `ssh-<account>.alwaysdata.net`.

---

## Step 3: Clone & Configure Over SSH

Connect via SSH (`ssh <account>@ssh-<account>.alwaysdata.net`) and run:

```bash
cd ~
git clone https://github.com/<YOUR_GITHUB_USERNAME>/stockpilot.git stockpilot
cd ~/stockpilot

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Prepare production .env
cp .env.production.example .env
php artisan key:generate
nano .env
```

Update the values in `.env`:
- `APP_URL=https://<account>.alwaysdata.net`
- `DB_HOST=mysql-<account>.alwaysdata.net`
- `DB_DATABASE=<account>_stockpilot`
- `DB_USERNAME=<your_mysql_user>`
- `DB_PASSWORD=<your_mysql_password>`
- `MAIL_*` (use Alwaysdata mailbox SMTP, Gmail App Password, or Mailtrap for testing)

Then run migrations, seed demo accounts/items (or skip `--seed` if entering live organization assets directly), link storage, and generate SVG QR codes:

```bash
php artisan migrate --force --seed
php artisan storage:link
php artisan stockpilot:generate-qr-codes
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Step 4: Configure Web Site & Free HTTPS

1. In Alwaysdata Admin Panel → **Web → Sites**:
   - Edit the default site (`<account>.alwaysdata.net`).
   - **Type:** `PHP`
   - **Root directory:** `/stockpilot/public`
   - **PHP version:** `8.2` (or `8.3`)
   - **SSL:** Enable **Force HTTPS** (Alwaysdata issues a free Let's Encrypt certificate automatically).
2. Open `https://<account>.alwaysdata.net` in a desktop or mobile browser and test `/scan` camera access!

---

## Step 5: Schedule Weekly Overdue Digest (Cron)

1. In Alwaysdata Admin Panel → **Advanced → Scheduled tasks**:
   - Click **Add a scheduled task**.
   - **Type:** `Command`
   - **Command:** `php /home/<account>/stockpilot/artisan schedule:run`
   - **Frequency:** Every `1` minute (or run `php /home/<account>/stockpilot/artisan stockpilot:send-overdue-digest` weekly on Mondays at `08:00`).

---

## Step 6: Updating After Future GitHub Pushes

Whenever you push updates to GitHub, SSH into Alwaysdata and run:

```bash
cd ~/stockpilot
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
