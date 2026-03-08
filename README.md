# Laravel E-Commerce API

A RESTful API for an e-commerce marketplace built using **Laravel**.
The system allows users to create accounts, open their own shops, add products, and purchase items from other stores.

This project focuses on backend architecture, API design, authentication, and order management.

---

## Features

* User authentication using **Laravel Sanctum**
* User registration and login
* User profile management
* Create and manage shops
* Add, update, and delete products
* Browse products from different shops
* Search for products and shops
* Order management system
* Favorites system
* Wallet balance system for purchases
* Admin dashboard capabilities

---

## Tech Stack

* PHP
* Laravel
* Laravel Sanctum
* MySQL
* RESTful API

---

## User Roles

### User

Users can:

* Register and log in
* Create their own shop
* Add and manage products
* Browse products from other shops
* Add products to favorites
* Place orders
* Pay using wallet balance

### Admin

Admin users can:

* Manage users
* Delete shops
* Delete products
* Monitor the platform

---

## API Structure

Main API modules include:

* Authentication
* Shops
* Products
* Orders
* Favorites
* Wallet / Balance

---

## Authentication

The API uses **Laravel Sanctum** for secure authentication.

Protected routes require a valid authentication token.

---

## Example API Endpoints

### Authentication

POST /api/register
POST /api/login
POST /api/logout

### Shops

GET /api/shops
POST /api/shops
GET /api/shops/{id}

### Products

GET /api/products
POST /api/products
PUT /api/products/{id}
DELETE /api/products/{id}

### Orders

POST /api/orders
GET /api/orders
GET /api/orders/{id}

### Favorites

POST /api/favorites
GET /api/favorites
DELETE /api/favorites/{id}

---

## Installation

Clone the repository:

```
git clone https://github.com/MayarMuslih/laravel-ecommerce-api.git
```

Install dependencies:

```
composer install
```

Copy environment file:

```
cp .env.example .env
```

Generate application key:

```
php artisan key:generate
```

Run migrations:

```
php artisan migrate
```

Start the development server:

```
php artisan serve
```

---

## Project Goal

This project was developed as part of a backend learning journey to practice building scalable RESTful APIs using Laravel.

---

## Author

Developed collaboratively as a backend project.
My contributions included implementing authentication, product management, order logic, and wallet-based payments.
