<div align="center">

# ⚡ TechCore E-commerce Platform

### A Modern Laravel Shopping Cart System

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Livewire](https://img.shields.io/badge/Livewire-3.x-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)](https://laravel-livewire.com)
[![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)

*Built as a technical assessment for Wadi Musa Tech*

[Features](#-features) • [Installation](#-installation) • [Screenshots](#-screenshots) • [Tech Stack](#-tech-stack)

</div>

---

## 📋 Project Overview

A full-featured e-commerce shopping cart system built with Laravel 11 and Livewire 3. Users can browse products, manage their cart in real-time, and complete purchases. The system includes automated notifications for low stock items and daily sales reporting sent via email.

---

## ✨ Features

### Core Functionality
- 🛍️ **Product Catalog** - Browse products with images, prices, and stock levels
- 🛒 **Shopping Cart** - Add, update quantities, and remove items
- 🔐 **Authentication** - Secure user registration and login (Laravel Breeze)
- ⚡ **Real-time Updates** - Instant UI updates without page refresh (Livewire)
- 📦 **Stock Management** - Visual indicators for low stock and out-of-stock items

### Advanced Features
- 📧 **Low Stock Alerts** - Automatic email notifications when products run low
- 📊 **Daily Sales Reports** - Scheduled reports of all sales sent to admin
- 🎯 **Queue System** - Background job processing for emails and notifications
- 💾 **Database-backed Cart** - Cart linked to authenticated users (not sessions)
- 🎨 **Modern UI** - Dark theme with gradients, animations, and responsive design

---

## 📸 Screenshots

### Welcome Page
<img src="docs/landingpage.png" alt="Welcome Page" width="100%">

*Modern landing page with hero section and call-to-action*

---

### Authentication
<div align="center">
<img src="docs/login.png" alt="Login" width="48%">
<img src="docs/rejester.png" alt="Register" width="48%">
</div>

*Secure authentication powered by Laravel Breeze*

---

### Product Browsing
<img src="docs/productlist.png" alt="Products Page" width="100%">

*Browse products with real-time stock indicators and smooth animations*

---

### Shopping Cart
<img src="docs/shopcart.png" alt="Shopping Cart" width="100%">

*Manage quantities, remove items, and view totals in real-time*

---

### Email Notifications
<img src="docs/email.png" alt="Low Stock Email" width="100%">

*Automated low stock alerts sent to admin users*

---

## 🛠️ Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| **Laravel** | 11.x | Backend framework |
| **Livewire** | 3.x | Reactive components |
| **Tailwind CSS** | 3.x | Utility-first styling |
| **Laravel Breeze** | Latest | Authentication scaffolding |
| **MySQL** | 8.0+ | Database |
| **PHP** | 8.2+ | Server-side language |
| **Composer** | 2.x | Dependency management |
| **NPM** | Latest | Frontend build tools |

---

## 📦 Installation

### Prerequisites

Ensure you have the following installed:
- **PHP** 8.2 or higher
- **Composer** 2.x
- **MySQL** 8.0+
- **Node.js** & **npm**
- **Git**

### Step-by-Step Setup

1. **Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/techcore-ecommerce.git
cd techcore-ecommerce
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install NPM packages and build assets**
```bash
npm install
npm run build
```

4. **Create environment file**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure database**

Edit your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=techcore_ecommerce
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

MAIL_MAILER=log
MAIL_FROM_ADDRESS="admin@techcore.test"
MAIL_FROM_NAME="${APP_NAME}"
```

6. **Create database**
```sql
CREATE DATABASE techcore_ecommerce;
```

7. **Run migrations and seed data**
```bash
php artisan migrate --seed
```

This creates:
- All necessary database tables
- Admin user: `admin@ecom.test` / `123456`
- 10 sample products with images

8. **Start the development servers**

Open **two terminal windows**:

**Terminal 1 - Web Server:**
```bash
php artisan serve
```

**Terminal 2 - Queue Worker:**
```bash
php artisan queue:work
```

9. **Access the application**
```
http://127.0.0.1:8000
```

---

## 👤 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@ecom.test` | `123456` |

Or register a new account via `/register`

---

## 🎯 Key Features Explained

### 1. Shopping Cart Management

**User Flow:**
1. Browse products at `/products`
2. Click "Add to Cart" on desired items
3. View cart at `/cart` (click cart icon in navbar)
4. Update quantities using +/- buttons
5. Remove unwanted items
6. Complete purchase with "Confirm Purchase & Send Email"

**Technical Implementation:**
- `CartItem` model links users to products
- Livewire provides real-time updates
- Stock validation before checkout
- Database transactions for data integrity

### 2. Low Stock Notification System

**How It Works:**
- Triggered during checkout process
- Checks each product's stock against `low_stock_threshold` (default: 10)
- If stock ≤ threshold, dispatches `LowStockNotification` job
- Job queued and processed by queue worker
- Email sent to admin with product details

**Files:**
```
app/Jobs/LowStockNotification.php
app/Mail/LowStockMail.php
resources/views/emails/low-stock.blade.php
```

**Testing:**
1. Add products to cart
2. Complete checkout
3. Check `storage/logs/laravel.log` for email

Example log entry:
```
Subject: Low Stock Alert: Mechanical Keyboard
Product: Mechanical Keyboard RGB
Current Stock: 2
Please restock soon.
```

### 3. Daily Sales Report

**How It Works:**
- Scheduled job runs daily at 20:00 (8 PM)
- Collects all orders created that day
- Aggregates data: products sold, quantities, revenue
- Sends comprehensive report to admin

**Schedule Configuration:**
Located in `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->job(new DailySalesReport())->dailyAt('20:00');
}
```

**Manual Testing:**
```bash
php artisan schedule:run
```

**Files:**
```
app/Jobs/DailySalesReport.php
app/Mail/DailySalesReportMail.php
resources/views/emails/daily-sales-report.blade.php
```

---

## 📂 Project Structure

```
techcore-ecommerce/
├── app/
│   ├── Http/
│   │   └── Livewire/
│   │       ├── ProductList.php       # Product catalog component
│   │       ├── ShoppingCart.php      # Cart management component
│   │       └── CartIcon.php          # Navbar cart indicator
│   ├── Jobs/
│   │   ├── LowStockNotification.php  # Queue job for stock alerts
│   │   └── DailySalesReport.php      # Scheduled sales report job
│   ├── Mail/
│   │   ├── LowStockMail.php          # Low stock email class
│   │   └── DailySalesReportMail.php  # Sales report email class
│   └── Models/
│       ├── User.php                  # User authentication
│       ├── Product.php               # Product catalog
│       ├── CartItem.php              # Shopping cart items
│       ├── Order.php                 # Completed orders
│       └── OrderItem.php             # Order line items
│
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_products_table.php
│   │   ├── xxxx_create_cart_items_table.php
│   │   ├── xxxx_create_orders_table.php
│   │   └── xxxx_create_order_items_table.php
│   └── seeders/
│       └── DatabaseSeeder.php        # Seeds admin + products
│
├── resources/
│   ├── views/
│   │   ├── livewire/
│   │   │   ├── product-list.blade.php
│   │   │   ├── shopping-cart.blade.php
│   │   │   └── cart-icon.blade.php
│   │   └── emails/
│   │       ├── low-stock.blade.php
│   │       └── daily-sales-report.blade.php
│   └── css/
│       └── app.css                   # Tailwind configuration
│
└── routes/
    └── web.php                       # Application routes
```

---

## 🗄️ Database Schema

### Products Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | Product name |
| description | text | Product details |
| price | decimal(10,2) | Product price |
| stock_quantity | integer | Current stock |
| low_stock_threshold | integer | Alert trigger (default: 10) |
| image | string | Image URL |
| timestamps | timestamp | Created/updated |

### Cart Items Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| product_id | bigint | Foreign key to products |
| quantity | integer | Item quantity |
| timestamps | timestamp | Created/updated |

### Orders Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| total_amount | decimal(10,2) | Order total |
| status | string | Order status |
| timestamps | timestamp | Created/updated |

### Order Items Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| order_id | bigint | Foreign key to orders |
| product_id | bigint | Foreign key to products |
| quantity | integer | Quantity ordered |
| price | decimal(10,2) | Price at purchase |
| timestamps | timestamp | Created/updated |

---

## 🧪 Testing Guide

### Basic Workflow Test

1. **Register/Login**
   - Navigate to `/register` or `/login`
   - Create account or use admin credentials

2. **Browse Products**
   - Go to `/products`
   - Observe stock indicators

3. **Add to Cart**
   - Click "Add to Cart" on products
   - Watch cart icon update

4. **Manage Cart**
   - Visit `/cart`
   - Increase/decrease quantities
   - Remove items
   - View real-time total updates

5. **Checkout**
   - Click "Confirm Purchase & Send Email"
   - Verify success message
   - Cart should be empty

6. **Verify Backend**
   - Check database for new order
   - View `storage/logs/laravel.log` for emails
   - Confirm stock was reduced

### Testing Low Stock Alerts

**Method 1: Via Database**
```sql
UPDATE products SET stock_quantity = 5 WHERE id = 1;
```

**Method 2: Via Checkout**
1. Add product with low stock to cart
2. Purchase enough to trigger alert
3. Check logs for email

### Testing Daily Sales Report

**Manual Trigger:**
```bash
php artisan schedule:run
```

**View Output:**
```bash
tail -f storage/logs/laravel.log
```

---

## 📝 Important Commands

```bash
# Clear application cache
php artisan optimize:clear

# Fresh migration with seed
php artisan migrate:fresh --seed

# Start queue worker (required for emails)
php artisan queue:work

# Test scheduler manually
php artisan schedule:run

# Restart queue after code changes
php artisan queue:restart

# View failed jobs
php artisan queue:failed

# Compile assets for production
npm run build
```

---

## 🚀 Deployment Notes

For production deployment:

### 1. Environment Configuration
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Real database
DB_HOST=your-db-host
DB_DATABASE=production_db
DB_USERNAME=production_user
DB_PASSWORD=strong_password

# Real mail service
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

# Queue driver
QUEUE_CONNECTION=redis
```

### 2. Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

### 3. Set Up Supervisor (Queue Worker)
```ini
[program:techcore-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/storage/logs/worker.log
```

### 4. Configure Cron (Scheduler)
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🎨 UI/UX Highlights

- **Dark Theme** - Professional dark mode with blue/cyan gradients
- **Responsive Design** - Fully functional on mobile, tablet, and desktop
- **Loading States** - Spinners and disabled states during async operations
- **Animations** - Smooth hover effects and transitions
- **Visual Feedback** - Success messages, badges, and status indicators
- **Empty States** - Friendly messages when cart/products are empty
- **Icon System** - Font Awesome icons for better UX

### Design System
- **Primary**: Blue to Cyan gradient
- **Success**: Green
- **Warning**: Orange/Red
- **Danger**: Red
- **Typography**: Inter (body), Orbitron (headings)

---

## ⏱️ Development Timeline

**Total Time:** ~5 hours

| Phase | Duration | Tasks |
|-------|----------|-------|
| **Core Setup & DB** | 30 mins | Fresh install, Breeze, & DB Schema relationships |
| **Cart & Livewire** | 1.5 hours | Real-time cart logic, stock validation, & state management |
| **Automation** | 1 hour | Implementation of Queue Jobs, Emails, & Scheduler |
| **Cyber UI/UX** | 1 hour | Tailwind custom dark theme, animations, & responsiveness |
| **QA & Docs** | 1 hour | Stress testing, bug squashing, & REA

---

## 🐛 Known Issues & Limitations

- Font Awesome CDN must be added to layout for icons
- Email previews require `MAIL_MAILER=log` in development
- Queue worker must run continuously for background jobs
- Scheduler requires cron job in production
- Product images use placeholder URLs (can be replaced)

---

## 🔒 Security Features

- ✅ Laravel Breeze authentication
- ✅ CSRF protection on forms
- ✅ SQL injection protection (Eloquent ORM)
- ✅ Password hashing (bcrypt)
- ✅ XSS protection (Blade templating)
- ✅ Mass assignment protection (fillable/guarded)

---

## 📚 Laravel Best Practices Used

- ✅ Eloquent relationships instead of raw queries
- ✅ Job queues for long-running tasks
- ✅ Mailable classes for emails
- ✅ Task scheduling for recurring jobs
- ✅ Database transactions for critical operations
- ✅ Form validation
- ✅ Resource controllers
- ✅ Blade components and layouts
- ✅ Environment-based configuration

---

## 🤝 Contributing

This is a technical assessment project. However, feedback and suggestions are welcome!

---

## 📄 License

MIT License - feel free to use this code for learning purposes.

---

## 👨‍💻 Author

**Nour**

---