# 📋 Product Requirement Document (PRD) — Toko Kopi Sembilan E-Commerce

**Document Version:** 1.3 (Master Complete Version)  
**Project Name:** Toko Kopi Sembilan Direct-to-Consumer (D2C) & B2B Specialty Coffee E-Commerce  
**Target Market:** Indonesia & International Specialty Coffee Enthusiasts / B2B Partners  
**Tech Stack:** Laravel 12, PHP 8.2+, MySQL, Filament v3, Tailwind CSS, Biteship API, Brevo HTTP API  

---

## 🎯 1. Executive Summary & Business Goals

Toko Kopi Sembilan is a specialty coffee roastery located in Kutorejo, Tuban. The primary goal of this application is to deliver a premium, modern, and reliable direct-to-consumer e-commerce platform that allows coffee lovers to purchase freshly roasted coffee beans, explore brewing guides, calculate real-time domestic shipping rates, and track orders seamlessly, while enabling B2B partners to submit wholesale inquiries.

---

## ☕ 2. Official Coffee Bean Catalog Data Specification

The following 8 official coffee bean offerings form the core product line of Toko Kopi Sembilan. All product detail pages, database seeders, and admin panels must conform to these exact attributes:

### 1. ARJUNA (Arabika) — Espresso Beans
* **Category:** Espresso Beans | **Variety:** Arabika
* **Altitude:** `1100 - 1300 MSAL` | **Region:** `Arjuna, West Java, Indonesia`
* **Process:** `Anaerobic natural` | **Varietal:** `Lini-S & Typica`
* **Sensory Notes:** `Bright Orange, Starfruit, Cherry, Plum, Black Tea, Brown Sugar`

### 2. DAMARA (Robusta) — Espresso Beans
* **Category:** Espresso Beans | **Variety:** Robusta
* **Altitude:** `450 MSAL` | **Region:** `Dampit, East Java, Indonesia`
* **Process:** `Natural` | **Varietal:** `Mix`
* **Sensory Notes:** `Dark Chocolate, Brown Sugar, Nutty`

### 3. NUTA (Arabika) — Espresso Beans
* **Category:** Espresso Beans | **Variety:** Arabika
* **Altitude:** `500 - 1200 MSAL` | **Region:** `Cerrado Mineiro, Brazil`
* **Process:** `Natural` | **Varietal:** `Bourbon, Caturra, Catuai`
* **Sensory Notes:** `Smooth Chocolate, Roasted Nut, Low Acidity`

### 4. PRANA (Arabika) — Filter Beans
* **Category:** Filter Beans | **Variety:** Arabika
* **Altitude:** `1300 MSAL` | **Region:** `Buleleng, Bali, Indonesia`
* **Process:** `Infused Natural` | **Varietal:** `Kopyol, Lini-S`
* **Sensory Notes:** `Juicy Peach, Jasmine, Stone Fruit, Pineapple`

### 5. VELANIA (Arabika) — Filter Beans
* **Category:** Filter Beans | **Variety:** Arabika
* **Altitude:** `1300 - 1600 MSAL` | **Region:** `Karo, Sumatra, Indonesia`
* **Process:** `Wethulled` | **Varietal:** `Catimor`
* **Sensory Notes:** `Floral, Tea Rose, Jasmine, Chocolate`

### 6. MARESA (Excelsa) — Filter Beans
* **Category:** Filter Beans | **Variety:** Excelsa
* **Altitude:** `600 MSAL` | **Region:** `Wonosalam, East Java, Indonesia`
* **Process:** `Mossto natural` | **Varietal:** `Dewevrel, Excelsa`
* **Sensory Notes:** `Sarsaparilla, Strawberry Juice, Mango Candy, Grape, Stevia`

### 7. PADMA (Arabika) — Filter Beans
* **Category:** Filter Beans | **Variety:** Arabika
* **Altitude:** `1400 - 1700 MSAL` | **Region:** `Patan Musara, Aceh, Indonesia`
* **Process:** `Natural` | **Varietal:** `Ateng, Bourbon, P88`
* **Sensory Notes:** `Raspberry, Ripe Mango, Cherry, Crisp Apple, Brown Sugar`

### 8. NAYARA (Arabika) — Filter Beans
* **Category:** Filter Beans | **Variety:** Arabika
* **Altitude:** `1800 MSAL` | **Region:** `Argopuro, East Java, Indonesia`
* **Process:** `Hermetically sealed natural` | **Varietal:** `Red cattura & Lini S-795`
* **Sensory Notes:** `Pineapple, Passion Fruit, Black Plum, Orange, Maple Syrup`

---

## 🔒 3. Security & Rate Limiting (Escalating Lockout Mechanism)

### Auth Login Rate Limiting Specification:
1. **Attempt Threshold:** Maximum of **5 failed login attempts** per IP & Email combination.
2. **Inline Lockout Interface:** Replaces generic full-page `429 TOO MANY REQUESTS` pages with inline, bilingual alert banners on `auth/login.blade.php`:  
   * *"Too many login attempts. Please try again in X seconds."* / *"Terlalu banyak percobaan login. Silakan coba lagi dalam X detik."*
3. **Form Locking & Live Countdown:** During an active lockout, all input fields (`email`, `password`, `remember`) and submit buttons are **disabled** (`disabled` attribute and grayed-out styles). A client-side JavaScript timer decrements the countdown in real-time every second and automatically unlocks the form at 0 seconds.
4. **Escalating Lockout Duration:**  
   * **1st Lockout:** 60 seconds (1 minute).
   * **2nd Lockout (if failed again after waiting):** 120 seconds (2 minutes).
   * **3rd Lockout:** 240 seconds (4 minutes).
   * **N-th Lockout:** Doubling duration `60 * 2^(N-1)` seconds (up to 1 hour max).
5. **Lockout Reset:** Successful authentication (`Auth::attempt`) clears rate limiter attempts and resets the lockout level back to 1.

---

## ⚙️ 4. Functional Requirements (FR)

### FR-1: Product Catalog & Metadata Management
* Render 8 coffee specs with exact metadata: Bean Type, Altitude, Region, Process, Varietal, and Tasting Note Descriptions.
* Support package size variations stored as numeric values (`200g`, `250g`, `500g`, `1000g`).

### FR-2: Shopping Cart & Server Synchronization
* Local storage cart state with server database synchronization (`cart_items`).

### FR-3: Checkout & Logistics (Biteship API Integration)
* Real-time shipping cost calculation & promo coupon validation.

### FR-4: Payment Processing & Order Expiration
* Manual Bank Transfer (BCA, BRI) & static QRIS code payments. Web-based payment proof upload form.

### FR-5: Real-time Order Tracking & PDF Invoice Generation
* Real-time Biteship tracking events & PDF Invoice download powered by `SimplePdf`.

---

## 🚀 5. Production Deployment Plan (Hostinger)

1. **Hostinger Environment:** PHP 8.2+, MySQL, Apache/Nginx.
2. **Production Commands:**
   ```bash
   php artisan storage:link
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```
3. **Cron Job Configuration:**
   ```bash
   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
   ```
