# Optical ERP (Laravel)

A starter Optical ERP / POS web application built with **Laravel**, **Blade**, **TailwindCSS (CDN)**, **DataTables**, **Select2**, and **MySQL**.  
It includes modules for dashboard, customers & prescriptions, basic inventory, sales screens, lab jobs, and a professional ERP-style sidebar layout.

## Requirements

- PHP 8.2+
- Composer
- MySQL (or compatible) database

## Setup

1. **Install PHP dependencies**

```bash
cd optical-erp
composer install
```

2. **Configure environment**

- Copy `.env.example` to `.env` if it does not already exist.
- Update database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=optical_erp
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

3. **Generate app key, run migrations & seed**

```bash
php artisan key:generate
php artisan migrate --seed
```

The seeder creates a default **Main Branch**, product categories (Frames, Lenses, Contact Lenses, Reading Glasses, Accessories), brands (Ray-Ban, Titan Eye+, Generic), sample products with stock, one customer (Walk-in), and one supplier.

4. **Serve the application**

```bash
php artisan serve
```

Then open `http://127.0.0.1:8000` in your browser.

## Modules implemented (complete)

- **Dashboard**: Today/month sales totals, low stock count, pending lab jobs, recent sales table (live data).
- **Branches**: List, Add Branch, store with validation.
- **Customers**: List (DataTables), Add Customer, store; placeholders for purchase history, balance, reminders.
- **Products**: List (with category/brand), Add Product (category & brand Select2, type, prices), store.
- **Product Categories & Brands**: List with product counts (seeded).
- **Suppliers**: List, Add Supplier, store.
- **Employees**: List (with branch), Add Employee (branch Select2), store.
- **Prescriptions**: List, New Prescription (customer Select2, OD/OS sphere/cylinder/axis/add, PD, lens recommendation), store.
- **Lab Jobs**: List (job #, branch, customer, status, technician), New Lab Job (branch, customer, technician, status, dates), store.
- **Sales**: Invoice list, **Create Sales Order** (branch, customer, date; line items with product select, qty, unit price, discount; AJAX line total & grand total; store creates invoice and decrements branch stock).
- **Purchases**: List, Create Purchase (branch, supplier, line items with product, qty, unit cost; store creates purchase and increments branch stock).
- **Database**: Full schema (branches, employees, customers, suppliers, product_categories, brands, products, branch_product_stocks, sales, sale_items, purchases, purchase_items, prescriptions, lab_jobs, notification_logs). All models have fillable, relationships, and casts.
- **ERP layout**: Full sidebar (Dashboard, Sales, Customers, Prescription, Inventory, Purchase, Suppliers, Accounting, Lab, Reports, Employees, Branches, Barcode, Notifications, Settings). Placeholder routes for reports, accounting, settings, etc.

## Frontend stack

- TailwindCSS (CDN), jQuery, DataTables (Tailwind theme), Select2 (CDN).
- Tables with class `.datatable` and selects with class `.select2` are auto-initialized in the layout.
- Sales order and purchase forms use inline JavaScript for dynamic rows and AJAX-style line total / grand total updates.

## Optional next steps

- Add authentication (e.g. Laravel Breeze) and role-based access.
- Implement full accounting (Chart of Accounts, journal entries, P&L, balance sheet).
- Add invoice print/PDF and WhatsApp/email send.
- Extend reports (daily/monthly sales, stock, profit) with real queries and export.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# OpticERPv02
