# Laravel E-Commerce & Marketplace API

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Sanctum](https://img.shields.io/badge/Sanctum-Auth-red?style=for-the-badge)](https://laravel.com/docs/sanctum)
[![MySQL](https://img.shields.io/badge/MySQL-Database-00758F?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Postman](https://img.shields.io/badge/Postman-Documented-FF6C37?style=for-the-badge&logo=postman&logoColor=white)](https://www.postman.com/)

A modular RESTful API engine for a multi-vendor e-commerce marketplace built using Laravel. The system enables users to establish virtual shops, list inventories, manage favorites, purchase items via integrated digital wallets, and auto-dispatch shipments to registered delivery drivers.

---

## Architecture & Core Modules

- **Authentication & RBAC:** Multi-role access control (Admin, User/Owner, Driver) powered by Laravel Sanctum.
- **Multi-Vendor Management:** Independent shop creation, catalog categorization, and scoped inventory controls.
- **Order & Wallet Engine:** Automated transaction processing deducting funds directly from customer digital wallets upon order placement.
- **Logistics Integration:** Dynamic order allocation assigning shipments to active platform drivers.
- **Automated Testing Suite:** Fully configured Postman collection with dynamic environment tokens and pre/post-request scripts.

---

## User Roles & Capabilities

| Role | Permissions |
| :--- | :--- |
| **Admin** | Platform monitoring, deleting shops/products, and overseeing logistics. |
| **User (Buyer / Seller)** | Creating shops, managing products, maintaining favorites, and placing orders using wallet balances. |
| **Driver** | Receiving automated delivery allocations for confirmed customer orders. |

---

## API Endpoints Overview

### 1. Authentication & Profile
- `POST /api/register/user` - Register new customer / vendor
- `POST /api/register/admin` - Register administrative account
- `POST /api/login/user` - User login (captures Sanctum token)
- `POST /api/login/admin` - Admin login
- `GET /api/profile` - Fetch authenticated user profile
- `POST /api/logout` - Invalidate current access token

### 2. Shops
- `GET /api/shop` - List public stores
- `GET /api/shop/{id}` - Fetch single store profile
- `GET /api/shops/search?name={query}` - Filter stores by query
- `POST /api/shops/store` - Register a new merchant shop
- `PUT /api/shop/{id}` - Update shop profile
- `DELETE /api/shop/{id}` - Admin-only shop deletion

### 3. Products
- `GET /api/product` - List all catalog products
- `GET /api/product/{id}` - Product details
- `GET /api/products/search?name={query}` - Keyword product search
- `GET /api/products/productsInShop?shop_id={id}` - Fetch products by shop
- `POST /api/products/store` - Publish new inventory item
- `PUT /api/product/{id}` - Update product pricing/stock
- `DELETE /api/product/{id}` - Remove product listing

### 4. Orders & Wallet
- `POST /api/order` - Place order (wallet deduction + driver assignment)
- `GET /api/orders` - View order history
- `GET /api/orders/{id}` - Detailed invoice breakdown
- `PUT /api/orders/{id}/state` - Transition status (`pending`, `accepted`, `delivered`)
- `DELETE /api/orders/{id}` - Cancel order

### 5. Favorites
- `GET /api/favorite` - Fetch user wishlists
- `POST /api/favorites` - Bookmark product
- `DELETE /api/favorites` - Remove bookmark

---

## Local Setup & Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/MayarMuslih/laravel-ecommerce-api.git
   cd laravel-ecommerce-api
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Configure Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local MySQL server.*

4. **Run Migrations & Seed Data:**
   ```bash
   php artisan migrate --seed
   ```

5. **Start Development Server:**
   ```bash
   php artisan serve
   ```

---

## Postman Collection Setup

An automated testing collection is included in `/postman`:
1. Import `postman/Laravel_Ecommerce_API.postman_collection.json` into Postman.
2. Ensure the collection variable `base_url` is set to `[http://127.0.0.1:8000/api](http://127.0.0.1:8000/api)`.
3. Execute `Login User` or `Login Admin`. The `token` variable will automatically sync for all authorized requests.
