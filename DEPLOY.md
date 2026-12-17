# Putting the website online

After the first-time setup, every update is one command in the server's terminal:

```bash
cd ~/unihub && bash deploy.sh
```

It gets the latest code from GitHub (`main`), installs packages, updates the database and refreshes the caches.

## Before you push to GitHub

If you changed the design (anything in `resources/`), build it first. The server does not do this.

```bash
npm run build
git add -A
git commit -m "Describe the change"
git push
```

Text, services, products, FAQs and settings are edited in the live dashboard. They do not go through GitHub.

## First-time setup (once)

The steps use cPanel. Replace anything in CAPITALS with your own details.

### 1. PHP version

cPanel > **MultiPHP Manager**: set the domain to **PHP 8.4** (8.3 or 8.5 also work).
Then open the other sites that live in `public_html`. If one stops working, put the old version back and ask your host to set PHP 8.4 for unihubug.com only.
If the site later complains about a missing extension, turn on `intl`, `mbstring`, `zip`, `fileinfo` and `pdo_mysql` under **Select PHP Version**.

### 2. Database

1. On your computer, open phpMyAdmin, choose `unihub_solutions`, then **Export** > **Export**. This file holds your content and accounts, so keep it private and never add it to GitHub.
2. cPanel > **MySQL Databases**: create a **new** database and a user (do not reuse the old site's) with a strong password. Add the user to the database with **All Privileges**. cPanel adds a prefix to both names, so copy the full names.
3. cPanel > **phpMyAdmin**: choose the new database, then **Import** the file from your computer.

Do not skip the import: it contains your super admin account.

### 3. Get the code

cPanel > **Terminal**:

```bash
cd ~
git clone https://github.com/phionaaladina/unihub-solutions-updated-site.git unihub
cd unihub
cp .env.example .env
nano .env
```

### 4. Fill in `.env`

Change these lines. In nano, save with **Ctrl+O**, **Enter**, and leave with **Ctrl+X**.

```ini
APP_ENV=production
APP_KEY=COPY_THE_WHOLE_VALUE_FROM_THE_.env_ON_YOUR_COMPUTER
APP_DEBUG=false
APP_URL=https://unihubug.com

LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=CPANELNAME_DATABASE
DB_USERNAME=CPANELNAME_USER
DB_PASSWORD="DATABASE_PASSWORD"

SESSION_SECURE_COOKIE=true
```

- Remove the `#` in front of any `DB_` line that has one.
- `APP_KEY` must match your computer's. It unlocks the saved mailbox password that came with the database.
- Leave `APP_DEBUG=false`. Turning it on would show private details to visitors when something fails.

Then run:

```bash
chmod 600 .env
bash deploy.sh
```

### 5. Connect the domain

`public_html` also holds other people's sites, so **never delete, rename or empty it**. The new site stays in `~/unihub`, and `public_html` only gets a link and a routing rule.

```bash
ln -s ~/unihub/public ~/public_html/_site
touch ~/public_html/.htaccess
cp ~/public_html/.htaccess ~/htaccess_backup
cat ~/unihub/server/public_html.htaccess ~/htaccess_backup > ~/public_html/.htaccess
```

Run these once only. What changes:

- `unihubug.com` shows the new site, and `unihubug.com/admin` opens the new dashboard.
- `unihubug.com/aladina`, `/wakskenneth`, `/media` and `/static` keep working, and so do the subdomains.
- Everything else in `public_html` (the old project, `admin`, `Secret`) stops being visible at unihubug.com. The files are not deleted.

To keep another folder visible, add its name to the list in `~/public_html/.htaccess`.

**To undo it:** `cp ~/htaccess_backup ~/public_html/.htaccess`

### 6. Check it

1. cPanel > **Domains**: turn on **Force HTTPS Redirect**.
2. Open the website and send a test booking.
3. Sign in at `/admin`, change your password if it was a temporary one, and use **Settings > Email > Send test email**.
4. Open `https://unihubug.com/.env`. It must show "Not Found" or "Forbidden". If you see any settings, undo step 5 straight away.
5. Open the other sites in `public_html` and check they still work.

## If something goes wrong

| What you see | What to do |
|---|---|
| **STOPPED: PHP 8.3 or newer was not found** | Run `ls /opt/cpanel/*/root/usr/bin/php`, then `PHP=THE_PATH bash deploy.sh` |
| **Composer is missing** | In the project folder run `curl -sS https://getcomposer.org/installer \| php`, then deploy again |
| **500 error on the website** | Run `tail -50 storage/logs/laravel.log` to see the reason |
| **git says local changes would be overwritten** | Someone edited files on the server. Run `git status` to see which before changing anything |
| **You changed `.env` and nothing happened** | Run `bash deploy.sh` again, because settings are cached |
| **An update broke the site** | On your computer: `git revert HEAD`, then `git push`, then deploy again |

## Backups

GitHub only has the code. Back these up from cPanel as well:

- the database (bookings, accounts, content, settings)
- `unihub/public/images/uploads` (photos added in the dashboard)
- `unihub/.env`
