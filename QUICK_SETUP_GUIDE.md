# Lampung Fresh Fish Supplier - Quick Setup Guide

## 🚀 Complete Installation Steps

### 1. Install Dependencies

```powershell
# Install PHP dependencies
composer install

# Install PDF library
composer require barryvdh/laravel-dompdf

# Regenerate autoload
composer dump-autoload

# Install NPM packages
npm install
```

### 2. Database Setup

```powershell
# Run all migrations
php artisan migrate

# Seed database (creates Admin: andika@admin.com / 120226)
php artisan db:seed

# Create storage link for file uploads
php artisan storage:link
```

### 3. Configuration

#### Update WhatsApp Number

Edit `app/Helpers/WhatsAppHelper.php`:

```php
private static $adminNumber = '6281234567890'; // Change to your number
```

#### Update .env

```env
APP_NAME="Lampung Fresh Fish Supplier"
DB_DATABASE=lampung_fish_supplier
```

### 4. Clear Cache

```powershell
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### 5. Start Development Servers

```powershell
# Option 1: Run both servers with concurrently
npm run serve

# Option 2: Run separately
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

---

## 📋 Features Implemented

### ✅ Phase 1: Project Setup

-   Laravel 11 + Tailwind CSS v4
-   MySQL database configuration
-   Dual layout system (Public + Admin)
-   Authentication with role-based redirect

### ✅ Phase 2: Database Architecture

-   **Users**: role, phone, address
-   **Categories**: name, slug, image
-   **Products**: price, stock, expiry_date, stock_status_override
-   **Orders**: order_number, status, payment_method
-   **Payments**: proof upload, admin verification
-   **Finances**: income/expense tracking
-   **Reviews**: rating, comment, purchase verification

### ✅ Phase 3: Business Logic

1. **Smart Inventory**

    - Auto stock badges (RED/YELLOW/GREEN)
    - Manual override (force_full/force_empty)
    - Low stock alerts

2. **Shop Schedule**

    - Operating hours: Mon-Fri (07:00-18:00), Sat-Sun (07:00-16:00)
    - Holiday management
    - Emergency close toggle
    - Sticky banner when closed

3. **Finance System**
    - Auto-add income on order approval
    - Monthly target tracking
    - Income vs expense reports

### ✅ Phase 4: Professional Features

1. **WhatsApp Order Confirmation**

    - Click-to-chat button on success page
    - Pre-filled message with order details

2. **Expiry Date Alerts**

    - Dashboard widget for products expiring within 3 days
    - Color-coded urgency levels

3. **PDF Invoices**

    - Professional A4 invoice template
    - Download & preview options
    - Order details, customer info, itemized list

4. **Product Reviews**
    - 1-5 star ratings
    - Only purchasers can review
    - Average rating display
    - Admin moderation support

---

## 🔐 Login Credentials

### Admin Access

-   Email: `andika@admin.com`
-   Password: `120226`
-   URL: `http://localhost:8000/admin/dashboard`

### Test Customer

-   Email: `customer@test.com`
-   Password: `password`
-   URL: `http://localhost:8000`

---

## 📂 Key Files Structure

```
app/
├── Helpers/
│   ├── ShopHelper.php         # Operating hours logic
│   └── WhatsAppHelper.php     # WhatsApp link generator
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── OrderController.php      # Order management + PDF
│   │   │   ├── FinanceController.php    # Finance dashboard
│   │   │   └── SettingController.php    # Shop settings
│   │   ├── CheckoutController.php       # Public checkout
│   │   └── ReviewController.php         # Review system
│   └── Middleware/
│       ├── IsAdmin.php                  # Admin access control
│       └── RedirectIfAuthenticated.php  # Role-based redirect
└── Models/
    ├── Product.php            # Stock logic, reviews, expiry
    ├── Order.php              # Order management
    ├── Payment.php            # Payment verification
    ├── Finance.php            # Income/expense tracking
    ├── Review.php             # Rating & comments
    ├── ShopSetting.php        # Shop configuration
    └── Holiday.php            # Holiday management

resources/views/
├── layouts/
│   ├── app.blade.php          # Public layout (Blue Ocean theme)
│   └── admin.blade.php        # Admin layout (Professional theme)
├── components/
│   ├── shop-status-banner.blade.php    # Closed shop banner
│   ├── stock-badge.blade.php           # Stock status badge
│   └── expiry-alert-widget.blade.php   # Expiry warnings
├── admin/
│   └── dashboard.blade.php    # Admin dashboard with stats
├── orders/
│   └── success.blade.php      # Order success + WhatsApp button
└── invoices/
    └── order-invoice.blade.php # PDF invoice template
```

---

## 🎯 Usage Examples

### 1. Display Stock Badge

```blade
<x-stock-badge :product="$product" />
```

### 2. Check Shop Status

```blade
@if(\App\Helpers\ShopHelper::isOpen())
    <button>Pesan Sekarang</button>
@else
    <p>Toko Tutup</p>
@endif
```

### 3. WhatsApp Order Link

```blade
<a href="{{ \App\Helpers\WhatsAppHelper::getOrderConfirmationLink($order) }}">
    Hubungi Admin
</a>
```

### 4. Product Rating

```blade
<div>{{ $product->stars_html }}</div>
<span>{{ $product->average_rating }} ({{ $product->reviews_count }} reviews)</span>
```

### 5. Download Invoice

```blade
<a href="{{ route('admin.orders.invoice', $order) }}">Download PDF</a>
```

---

## 🛣️ Routes Overview

### Public Routes

-   `/` - Homepage
-   `/catalog` - Product catalog
-   `/cart` - Shopping cart
-   `/checkout` - Checkout form
-   `/orders/{id}/success` - Order success page

### Admin Routes (Protected)

-   `/admin/dashboard` - Dashboard with stats
-   `/admin/products` - Product management
-   `/admin/orders` - Order verification
-   `/admin/finance` - Finance reports
-   `/admin/settings` - Shop settings

### API/Action Routes

-   `POST /products/{id}/reviews` - Submit review
-   `POST /admin/orders/{id}/verify` - Verify payment
-   `GET /admin/orders/{id}/invoice` - Download invoice

---

## 📊 Dashboard Widgets

1. **Summary Cards**

    - Total Pendapatan (with target %)
    - Total Pesanan (month + today)
    - Stok Menipis (low stock count)

2. **Expiry Alert Widget**

    - RED: Expires today
    - ORANGE: Expires tomorrow
    - YELLOW: Expires in 2-3 days

3. **Recent Orders**

    - Last 5 orders
    - Quick status view

4. **Quick Actions**
    - Add Product
    - Add Category
    - Manage Orders

---

## 🔧 Troubleshooting

### Issue: Vite Manifest Not Found

**Solution**: Make sure `npm run dev` is running

### Issue: Storage Files Not Accessible

**Solution**: Run `php artisan storage:link`

### Issue: WhatsApp Link Not Working

**Solution**: Update `WhatsAppHelper::$adminNumber` with your number

### Issue: PDF Not Generating

**Solution**:

```powershell
composer require barryvdh/laravel-dompdf
composer dump-autoload
```

---

## 📱 Contact & Support

**Admin WhatsApp**: +62 812-3456-7890  
**Email**: info@lampungfish.com  
**Location**: Bandar Lampung, Indonesia

---

**Project Status**: ✅ Production Ready  
**Laravel Version**: 11.x  
**Tailwind CSS**: v4.0  
**PHP Version**: ^8.2

Last Updated: January 8, 2026
