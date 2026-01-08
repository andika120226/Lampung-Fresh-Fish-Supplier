# Lampung Fresh Fish Supplier - Advanced Business Logic Implementation

## 📦 Overview

This document describes the implementation of 3 advanced business features:

1. **Smart Inventory (Stock Logic)**
2. **Shop Schedule & Holiday System**
3. **Payment & Finance Tracking**

---

## 🎯 Feature 1: Smart Inventory System

### Database Changes

-   **Migration**: `2026_01_08_000004_add_stock_status_override_to_products.php`
-   **Column Added**: `stock_status_override` (enum: 'auto', 'force_full', 'force_empty')

### Product Model Logic

**File**: `app/Models/Product.php`

#### Stock Badge System

```php
$product->stock_badge
// Returns: ['color' => 'red|yellow|green', 'text' => 'Habis|Terbatas|Tersedia']
```

**Rules**:

-   `force_empty` → RED "Habis" (always)
-   `force_full` → GREEN "Tersedia" (always)
-   `stock == 0` → RED "Habis"
-   `stock < 10` → YELLOW "Terbatas"
-   `stock >= 10` → GREEN "Tersedia"

#### Usage in Blade

```blade
<x-stock-badge :product="$product" />
```

### Scopes Available

```php
Product::active()      // Only active products
Product::inStock()     // Only in-stock products
Product::lowStock()    // Stock < 10 (for dashboard alerts)
```

---

## 🕒 Feature 2: Shop Schedule & Holiday System

### Database Tables

#### 1. `shop_settings` Table

**Migration**: `2026_01_08_000005_create_shop_settings_table.php`

**Default Settings**:

-   `emergency_close` (boolean) - Manual close toggle
-   `emergency_close_message` (text) - Custom message
-   `monthly_target_income` (text) - Target revenue

#### 2. `holidays` Table

**Migration**: `2026_01_08_000006_create_holidays_table.php`

**Columns**: date, name, note, is_active

### ShopHelper Class

**File**: `app/Helpers/ShopHelper.php`

#### Operating Hours

-   **Monday - Friday**: 07:00 - 18:00 WIB
-   **Saturday - Sunday**: 07:00 - 16:00 WIB

#### Usage

```php
use App\Helpers\ShopHelper;

// Check if shop is open
if (ShopHelper::isOpen()) {
    // Allow orders
}

// Get closed reason
$reason = ShopHelper::getClosedReason();

// Show banner on public pages
<x-shop-status-banner />
```

### Admin Controls

**Controller**: `app/Http/Controllers/Admin/SettingController.php`

**Routes**:

-   Toggle Emergency Close
-   Add/Remove Holidays
-   Enable/Disable specific holidays

---

## 💰 Feature 3: Payment & Finance Tracking

### Database Tables

#### 1. `orders` Table

**Migration**: `2026_01_08_000007_create_orders_table.php`

**Columns**: order_number, user_id, total_amount, status, payment_method, shipping_address, phone, notes

**Status Flow**:

```
pending → paid → processing → shipped → delivered
         ↓
    cancelled (if rejected)
```

#### 2. `order_items` Table

**Migration**: `2026_01_08_000008_create_order_items_table.php`

**Columns**: order_id, product_id, quantity, price (snapshot), subtotal

#### 3. `payments` Table

**Migration**: `2026_01_08_000009_create_payments_table.php`

**Columns**: order_id, payment_method, proof_image, amount, status, admin_note, verified_at, verified_by

**Payment Methods**:

-   Transfer BCA
-   DANA
-   QRIS

#### 4. `finances` Table

**Migration**: `2026_01_08_000010_create_finances_table.php`

**Columns**: type (income/expense), amount, date, category, description, order_id, created_by

### Controllers

#### CheckoutController (Public)

**File**: `app/Http/Controllers/CheckoutController.php`

**Flow**:

1. User adds items to cart
2. User uploads payment proof
3. Order created with status "pending"
4. Payment record created with status "pending"
5. Product stock reduced

#### OrderController (Admin)

**File**: `app/Http/Controllers/Admin/OrderController.php`

**Actions**:

-   `index()` - View all orders
-   `show($order)` - View order details
-   `verifyPayment($order)` - Verify/Reject payment
-   `updateStatus($order)` - Update order status

**Verification Flow**:

```php
Admin Verifies → Order status = 'paid'
              → Finance record created (income)
              → Auto-add to monthly revenue

Admin Rejects → Order status = 'cancelled'
             → Payment rejected
```

#### FinanceController (Admin)

**File**: `app/Http/Controllers/Admin/FinanceController.php`

**Features**:

-   Monthly income/expense tracking
-   Target vs Actual comparison
-   Daily income chart data
-   Manual expense entry
-   Update monthly target

### Finance Model Logic

**File**: `app/Models/Finance.php`

#### Static Methods

```php
Finance::getCurrentMonthIncome()
// Returns: Total income for current month

Finance::getMonthlyTargetPercentage()
// Returns: Percentage of target achieved

Finance::getTotalIncome($startDate, $endDate)
Finance::getTotalExpense($startDate, $endDate)
```

### Dashboard Integration

**File**: `resources/views/admin/dashboard.blade.php`

**Real-time Data**:

-   Total Pendapatan (Current month income vs target)
-   Total Pesanan (Order count)
-   Stok Menipis (Low stock alert count)

---

## 🎨 UI Components

### 1. Shop Status Banner

**File**: `resources/views/components/shop-status-banner.blade.php`

Displays sticky red banner when shop is closed. Shows:

-   Closed reason (holiday, time, emergency)
-   Operating hours

### 2. Stock Badge

**File**: `resources/views/components/stock-badge.blade.php`

Color-coded stock status badge:

-   RED: Out of stock
-   YELLOW: Limited stock
-   GREEN: Available

---

## 🔄 Complete Workflow Example

### Customer Checkout Flow

```
1. Customer adds products to cart
2. Goes to checkout page
3. Fills shipping details
4. Selects payment method (BCA/Dana/QRIS)
5. Uploads payment proof image
6. Order created (status: pending)
7. Payment created (status: pending)
8. Stock reduced immediately
```

### Admin Order Processing Flow

```
1. Admin sees new order in Orders page
2. Views payment proof image
3. Verifies payment:
   - If VERIFIED:
     * Order status → 'paid'
     * Finance record created (income)
     * Revenue added to monthly total
   - If REJECTED:
     * Order status → 'cancelled'
     * Payment rejected
4. Admin updates order status:
   processing → shipped → delivered
```

---

## 📊 Admin Dashboard Insights

### Summary Cards (Real-time)

1. **Total Pendapatan**

    - Current month income
    - Target comparison
    - Percentage achieved

2. **Total Pesanan**

    - Month total
    - Today's count

3. **Stok Menipis**
    - Products with stock < 10
    - Alert to restock

---

## 🛠️ Setup Commands

```powershell
# 1. Run new migrations
php artisan migrate

# 2. Regenerate autoload (for ShopHelper)
composer dump-autoload

# 3. Seed database
php artisan db:seed

# 4. Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# 5. Create storage link
php artisan storage:link
```

---

## 📁 Files Created

### Migrations (7 files)

-   `2026_01_08_000004_add_stock_status_override_to_products.php`
-   `2026_01_08_000005_create_shop_settings_table.php`
-   `2026_01_08_000006_create_holidays_table.php`
-   `2026_01_08_000007_create_orders_table.php`
-   `2026_01_08_000008_create_order_items_table.php`
-   `2026_01_08_000009_create_payments_table.php`
-   `2026_01_08_000010_create_finances_table.php`

### Models (8 files)

-   `app/Models/Product.php` (updated)
-   `app/Models/Category.php`
-   `app/Models/ShopSetting.php`
-   `app/Models/Holiday.php`
-   `app/Models/Order.php`
-   `app/Models/OrderItem.php`
-   `app/Models/Payment.php`
-   `app/Models/Finance.php`

### Controllers (4 files)

-   `app/Http/Controllers/Admin/OrderController.php`
-   `app/Http/Controllers/Admin/FinanceController.php`
-   `app/Http/Controllers/Admin/SettingController.php`
-   `app/Http/Controllers/CheckoutController.php`

### Helpers (1 file)

-   `app/Helpers/ShopHelper.php`

### Blade Components (2 files)

-   `resources/views/components/shop-status-banner.blade.php`
-   `resources/views/components/stock-badge.blade.php`

---

## 🔐 Security Notes

-   Payment proofs stored in `storage/app/public/payments`
-   Only admins can verify payments (middleware protected)
-   Stock reduced immediately on order (prevents overselling)
-   Finance records immutable (created_by tracking)

---

## 🎯 Next Steps

1. Create admin views for:
    - Orders management
    - Finance dashboard
    - Settings page
2. Create public catalog with stock badges
3. Create checkout page with payment upload
4. Add email notifications
5. Add order tracking for customers
