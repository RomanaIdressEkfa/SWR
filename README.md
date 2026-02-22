# SWR - Shopping with Radhika

**Shopping with Radhika (SWR)** is a simple yet powerful e-commerce application designed to sell personal created products. Built with the TALL stack (Tailwind CSS, Alpine.js, Laravel, Livewire), it offers a seamless shopping experience for customers and a robust management system for administrators and employees.

## 🚀 Features

### 🛍️ Customer Experience
*   **Home Page**: Showcases "In-Stock" and "Pre-Order" products with attractive layouts.
*   **Product Catalog**: Browse products by categories, view detailed product information, images, and variants (Size/Color).
*   **Smart Cart**: Dynamic shopping cart with real-time updates.
*   **Secure Checkout**: Streamlined checkout process for logged-in users.
*   **User Account**:
    *   Secure Login & Registration.
    *   Profile Management.
    *   Order History tracking.
*   **Mobile Optimized**: Fully responsive design that works perfectly on mobile, tablets, and desktops.

### 🏢 Admin & Employee Dashboard
*   **Dashboard Overview**: Real-time statistics on Sales, Orders, and Products.
*   **Product Management**:
    *   Create, Edit, and Delete products.
    *   **Variant Support**: Manage product sizes and colors with flexible stock tracking.
    *   **Image Management**: Upload and manage multiple product images.
    *   **Validation**: Relaxed validation allows optional variants for simpler products.
*   **Order Management**: Track and update order statuses (Pending, Processing, Completed, etc.).
*   **User Management**:
    *   **Role-Based Access Control (RBAC)**: Manage Admins, Employees, and Customers.
    *   **Permissions**: Granular control over what users can see and do.
    *   **Employee Management**: Create and manage employee accounts with specific roles.
*   **Point of Sale (POS)**:
    *   **New Sale**: Interface for processing in-person sales.
    *   **History**: View past POS transactions.
*   **Stock Management**:
    *   **Stock Alerts**: Notifications for low-stock items to ensure timely restocking.
*   **Settings & Configuration**:
    *   **Shipping Locations**: Manage delivery areas and costs.
    *   **General Settings**: Configure homepage limits, maintenance mode, and social links.
    *   **Profile Settings**: Admin profile and password management.

## 🛠️ Technology Stack
*   **Framework**: [Laravel 12](https://laravel.com)
*   **Frontend**: [Livewire 3](https://livewire.laravel.com) & [Blade](https://laravel.com/docs/blade)
*   **Styling**: [Tailwind CSS](https://tailwindcss.com) & [Flux UI](https://fluxui.dev)
*   **Interactivity**: [Alpine.js](https://alpinejs.dev)
*   **Database**: MySQL
*   **Modals**: Wire Elements Modal

## 📦 Installation

1.  **Clone the repository**
    ```bash
    git clone https://github.com/MDARH/SWR.git
    cd simcommerce
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database credentials in the `.env` file.*

4.  **Database Migration & Seeding**
    ```bash
    php artisan migrate --seed
    ```

5.  **Build Assets**
    ```bash
    npm run build
    ```

6.  **Run Application**
    ```bash
    php artisan serve
    ```

## 🔄 Live Server Updates

### Sync Permissions
If employees are missing access to product editing or other features on the live server, run the following command to update role permissions:
```bash
php artisan app:sync-permissions
```
```bash
php artisan fix:order110
```

## 📝 Release Notes (v1.0.5)
See [RELEASE_NOTES.md](RELEASE_NOTES.md) for detailed change logs.

## 📄 License
This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
