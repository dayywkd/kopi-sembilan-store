# 🤖 AGENT.md — Context & Guidelines for AI Assistants
> **Project Name:** Toko Kopi Sembilan E-Commerce  
> **Repository:** `dayywkd/kopi-sembilan-store`  
> **Primary Language:** Bahasa Indonesia (for communication) / English & Indonesian (for application localization)

---

## 📌 1. Project Overview & Technology Stack

Toko Kopi Sembilan is a specialty coffee e-commerce web application built on Laravel 12. It features a modern, responsive monochrome UI/UX, real-time shipping calculation via Biteship API, dynamic bilingual localization (ID/EN), numeric inventory auto-sold-out triggers, custom customer dashboard, and a Filament v3 Admin Panel.

* **Framework & Core:** Laravel 12 (PHP 8.2+), Blade Templating
* **Styling & Icons:** Tailwind CSS (CDN), Material Symbols Outlined, Google Fonts (`Outfit`, `Adelle Sans Ara`)
* **Admin Panel:** Filament v3 (`app/Filament/Resources`)
* **Auth Security:** Inline Rate Limiting with Escalating Lockout (60s, 120s, 240s...) and live JS countdown timer
* **Mail Transport:** Brevo HTTP API (`symfony/brevo-mailer` over Port 443)
* **Logistics & Tracking:** Biteship API (`/v1/trackings`, `/v1/rates`)
* **PDF Generator:** `App\Support\SimplePdf` zero-dependency PDF engine

---

## 🔒 2. Custom Login Rate Limiting & Escalating Lockout Rules

AI Assistants must maintain the following authentication rate limiting logic when modifying auth controllers or views:

1. **Attempt Limit:** 5 failed attempts per IP & Email combination (`$throttleKey`).
2. **Escalating Lockout Multiplier:**  
   * **1st Lockout:** 60 seconds (1 minute).  
   * **2nd Lockout:** 120 seconds (2 minutes).  
   * **3rd Lockout:** 240 seconds (4 minutes).  
   * **N-th Lockout:** `min(60 * pow(2, $level - 1), 3600)` seconds.
3. **Inline Response (No Full 429 Page):** `AuthController::login` intercepts lockouts and redirects `back()` with `session('lockout_seconds')`.
4. **Form Disabling & Live Timer:** `login.blade.php` displays a red timer banner, disables input elements (`#email`, `#password`, `#remember`, `#submit-btn`), and executes a 1-second interval countdown to unlock form inputs automatically at 0.

---

## ☕ 3. Official Coffee Bean Offerings Reference Data

1. **ARJUNA (Arabika)** — Espresso Beans (`1100 - 1300 MSAL`, West Java, Anaerobic natural)
2. **DAMARA (Robusta)** — Espresso Beans (`450 MSAL`, East Java, Natural)
3. **NUTA (Arabika)** — Espresso Beans (`500 - 1200 MSAL`, Brazil, Natural)
4. **PRANA (Arabika)** — Filter Beans (`1300 MSAL`, Bali, Infused Natural)
5. **VELANIA (Arabika)** — Filter Beans (`1300 - 1600 MSAL`, Sumatra, Wethulled)
6. **MARESA (Excelsa)** — Filter Beans (`600 MSAL`, East Java, Mossto natural)
7. **PADMA (Arabika)** — Filter Beans (`1400 - 1700 MSAL`, Aceh, Natural)
8. **NAYARA (Arabika)** — Filter Beans (`1800 MSAL`, East Java, Hermetically sealed natural)

---

## ⚙️ 4. Environment & CLI Execution Rules

* **PHP Executable Path (Windows / Laragon):**  
  Always use the PHP 8.2 binary when executing `artisan` commands via CLI:
  ```bash
  C:\laragon\bin\php\php-8.2.20-Win32-vs16-x64\php.exe artisan <command>
  ```
* **Git Commit Standard:**  
  Use conventional commit prefixes: `feat:`, `fix:`, `docs:`, `style:`, `refactor:`, `test:`.
* **PowerShell Command Separation:**  
  Use `;` instead of `&&` when running multiple commands sequentially in PowerShell.

---

## 🚀 5. Hostinger Production Deployment Checklist

1. **PHP Version & Extensions:** PHP 8.2+. Ensure `bcmath`, `intl`, `zip`, `pdo_mysql`, `mbstring`, `openssl`, `curl` are enabled.
2. **Production Commands:**
   ```bash
   php artisan storage:link
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```
3. **Cron Job Setup:**  
   Add to Hostinger Cron Jobs to handle 24-hour auto-expiring unpaid orders:
   ```bash
   * * * * * cd /home/u123456789/domains/yourdomain.com/public_html && php artisan schedule:run >> /dev/null 2>&1
   ```
