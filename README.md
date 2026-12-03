# Community Pantry Inventory and Donation Tracker

A Laravel 12 / PHP 8.2+ application with session login, three roles, and AJAX navigation. The interface uses Blade, Bootstrap 5.3, Bootstrap Icons, Chart.js, Literata, and Hanken Grotesk from CDNs. No asset build is required.

[Get the code](#1-get-the-code-from-github) · [Set up the host](#2-set-up-xampp-and-laravel) · [Open it on another computer](#3-share-the-app-on-your-local-network) · [Run the demo](#4-demonstrate-the-system) · [Deploy for internet access](#5-choose-hosting-for-internet-access)

| Role | Demo email | Password |
| --- | --- | --- |
| Admin | admin@pantry.test | Admin@12345 |
| Assistant Admin | assistant@pantry.test | Assistant@12345 |
| User | user@pantry.test | User@12345 |

Change the demo passwords outside local development. On an existing pantry database, run `php artisan migrate` and then `php artisan db:seed` to seed accounts. Pantry samples are inserted only when the pantry is empty.

```powershell
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=AssistantAdminSeeder
php artisan migrate:fresh --seed
```

The two account seeders reset their respective demo passwords and reactivate those accounts. Set the optional `SEED_ADMIN_PASSWORD` and `SEED_ASSISTANT_PASSWORD` values before running them if you want custom passwords. `migrate:fresh` drops all tables in the configured database.

## 1. Get the code from GitHub

Install Git, Composer, and XAMPP with PHP 8.2 or newer on the Windows computer that will host the app. Client computers only need a browser. Replace the example GitHub URL with your repository URL.

```powershell
git clone https://github.com/cayatanojohanabscrim-maker/Pantry-Tracker-System.git pantryTrackerSystem
cd pantryTrackerSystem
```

If you already cloned the repository, open that directory and run `git pull --ff-only` to get updates. The project folder must contain `artisan` and `composer.json`.

If this project is still only on your computer, create an empty GitHub repository. From the project directory, run `git init -b main`, then verify that `.env`, `vendor/`, and `node_modules/` are ignored before staging files. Review `git status --short` before committing.

```powershell
git add .
git status --short
git commit -m "Add community pantry tracker"
git remote add origin https://github.com/cayatanojohanabscrim-maker/Pantry-Tracker-System.git
git push -u origin main
```

## 2. Set up XAMPP and Laravel

1. Start **Apache** and **MySQL** in XAMPP.
2. In phpMyAdmin, create a database named `community_pantry` with collation `utf8mb4_unicode_ci`, or run:

   ```sql
   CREATE DATABASE community_pantry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. From the project directory, install dependencies and create the local environment file:

   ```powershell
   composer install
   if (-not (Test-Path .env)) {
       Copy-Item .env.example .env
       php artisan key:generate
   }
   ```

4. Use these database settings in `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=community_pantry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Build and seed the database:

   ```powershell
   php artisan migrate --seed
   ```

6. Start the app:

   ```powershell
   php artisan serve
   ```

7. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Updating the host later

Back up the database first. From the original clone, run `git pull --ff-only`, `composer install`, `php artisan migrate`, and `php artisan optimize:clear`. Restart the serving process if needed. Keep the existing `.env` and application key.

## 3. Share the app on your local network

Use this for a demo with sample data on trusted home or office Wi-Fi or Ethernet. The URL uses HTTP, so avoid real credentials or donor data. Both computers must be on the same network and able to reach each other.

1. On the host, run `ipconfig` and find the **IPv4 Address** under the active Wi-Fi or Ethernet adapter. This walkthrough uses `192.168.1.50` as an example. Substitute your actual IP address.
2. Stop the local Artisan server with **Ctrl+C**. Set the following in the host’s `.env`:

   ```dotenv
   APP_URL=http://192.168.1.50:8000
   APP_DEBUG=false
   ```

3. Leave MySQL running in XAMPP and start Laravel on the host’s LAN address:

   ```powershell
   php artisan config:clear
   php artisan serve --host=192.168.1.50 --port=8000
   ```

4. If Windows Firewall blocks access, on the host open PowerShell as administrator. Allow TCP port 8000 on the **Private** profile for the local subnet. Use this rule only on a trusted network. [Microsoft firewall rule reference](https://learn.microsoft.com/en-us/powershell/module/netsecurity/new-netfirewallrule?view=windowsserver2025-ps)

   ```powershell
   New-NetFirewallRule -DisplayName "Pantry LAN demo" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 8000 -LocalAddress 192.168.1.50 -RemoteAddress LocalSubnet -Profile Private
   ```

5. Open **http://192.168.1.50:8000** on the host, then open the same URL on the other computer. Sign in there and confirm the Dashboard appears. The host runs PHP and MySQL, and all clients see the same inventory. Keep the host awake and the Artisan terminal running. Bootstrap, fonts, and charts load from CDNs, so client browsers also need internet access for those assets.

If the second computer cannot connect, run `Test-NetConnection 192.168.1.50 -Port 8000` from its PowerShell. If the test fails, check the host’s current IP, server output, firewall profile, and whether the Wi-Fi isolates clients. Use the host IP in the browser. `localhost` and `127.0.0.1` point back to each client itself. MySQL stays on the host at `127.0.0.1:3306`.

After the demo, stop the Artisan server with **Ctrl+C**. If you added the demo firewall rule, remove it from an elevated PowerShell with `Remove-NetFirewallRule -DisplayName "Pantry LAN demo"`.

## 4. Demonstrate the system

Use the seeded accounts above and a demo database. Start as **Admin** on the host and as the read-only **User** on the second computer.

| Step | What to do | What to check |
| --- | --- | --- |
| 1. Start at the Dashboard | Sign in and review the stock summary and restock list. | The restock list includes items at or below their thresholds, including items at zero. |
| 2. Set up a category and item | In **Categories**, add `Demo Supplies`. In **Items**, add `Demo Rice` to that category with unit `bags`, initial quantity **0**, and threshold **5**. | The item starts at **0 bags** and shows **Out**. Click the item row to open its details. |
| 3. Add a donor | In **Donors**, add `Demo Donor` as an individual. Contact details can be left blank. | The donor appears in the donation form. |
| 4. Record a donation | In **Donations**, select **Record donation**, choose the demo item and donor, enter **10** bags and today’s date, then confirm. | The donation appears in the ledger and item stock becomes **10 bags**. On the second computer, reopen **Items** or refresh to see the shared quantity. |
| 5. Edit the donation | Edit the same donation and change **10** bags to **3**, then confirm. | Item stock becomes **3 bags**, the gauge shows **Low**, and the item appears in **Needs restocking**. |
| 6. Search and report | Search for `Demo Rice` in **Items**, try category and stock filters, then use **Clear** to reset. In **Reports**, filter to the donation’s date and choose **Export CSV** or **Print**. | Item filters apply automatically. The report history and CSV include the demo donation when its date is in range. |
| 7. Check permissions | Sign in as **Assistant Admin**, then as **User**. Open **Profile** to see the current account. | Assistant Admin can create and edit pantry records and access reports. User can view Dashboard, Items, Categories, and Donations. Users and Activity log are Admin-only, as are delete actions. |
| 8. Review activity and clean up | As Admin, open **Activity log** to review the changes. Delete the demo donation, then delete the demo item, donor, and category if desired. | Deleting the donation returns stock to **0 bags**. Items and donors with donation history, and categories still in use, are protected from deletion. |

## 5. Choose hosting for internet access

For access from computers outside your network, deploy the GitHub repository to a Laravel-capable server with PHP 8.2+, MySQL, and HTTPS. GitHub stores the code. The hosting server runs Laravel and holds the shared database.

1. Connect the GitHub repository to the host or clone it on the server. Point the web server’s document root to Laravel’s `public/` directory.
2. Configure a server-only `.env` with `APP_ENV=production`, `APP_DEBUG=false`, the HTTPS `APP_URL`, and credentials for a dedicated database user. Generate `APP_KEY` once for a new deployment.
3. Run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, and `php artisan optimize`. Set up named staff accounts with unique passwords before sharing the link. Review who should be able to register, since this app has a registration page.
4. Open the HTTPS URL from a separate network and verify sign-in and inventory access. Back up the database before updates and leave the demo account seeders for local use.

Use a production web server for this setup. Keep the Artisan demo port and MySQL off the public internet. [Laravel deployment guide](https://laravel.com/framework/docs/12.x/deployment)

## Required PHP extensions

Enable `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`, and `filter` in XAMPP's `php.ini`. The tests use `pdo_sqlite` and an in-memory database.

## Application files

```text
app/
├── Http/
│   ├── Controllers/{Dashboard,Category,Item,Donor,Donation,Report}Controller.php
│   └── Requests/{Store,Update}{Category,Item,Donor,Donation}Request.php
├── Models/{Category,Item,Donor,Donation}.php
├── Providers/AppServiceProvider.php
└── Services/InventoryService.php
database/
├── migrations/2026_11_18_00000{1..4}_create_*_table.php
└── seeders/DatabaseSeeder.php
public/css/app.css
resources/views/
├── layouts/app.blade.php
├── partials/{flash,status}.blade.php
├── dashboard.blade.php
├── categories/index.blade.php
├── items/{index,create,edit,show,_form}.blade.php
├── donors/{index,create,edit,show,_form}.blade.php
├── donations/{index,create,edit,show,_form}.blade.php
└── reports/index.blade.php
routes/web.php
tests/Feature/InventoryServiceTest.php
```

## Verification

```powershell
php artisan test
php artisan route:list --except-vendor
php artisan view:cache
```
