# E-commerce API

A RESTful E-commerce API built with **Laravel 12**, **PHP**, **MySQL**, and **Laravel Sanctum**. The project provides customer and admin functionality, product and category management, shopping cart operations, checkout, and order management.

## Features

### Authentication and Authorization
- Customer registration and login.
- API authentication using Laravel Sanctum.
- Secure logout by deleting the current access token.
- Role-based authorization for customers and admins.
- Admin registration restricted to existing admins.

### Categories
- Public category listing and details.
- Admin-only category creation, updating, and deletion.
- Prevents deleting categories that still contain products.

### Products
- Public product listing and details.
- Admin-only product creation, updating, and deletion.
- Product pagination.
- Product soft deletion.
- Product stock management.
- Products are associated with categories.

### Shopping Cart
- Customers can add products to their carts.
- Update and remove cart items.
- Prevent duplicate product entries in the same cart.
- Calculate item subtotals and cart totals.
- Handle unavailable and soft-deleted products.
- Validate available stock before updating cart quantities.

### Checkout and Orders
- Checkout is handled by the backend.
- Validates cart contents and product availability.
- Calculates order totals using current database prices.
- Creates orders and order items.
- Stores product name and unit price snapshots in order items.
- Decreases product stock after successful checkout.
- Uses database transactions and row-level locking to protect stock and order operations.

### Order Management
- Customers can view their own orders.
- Admins can view all orders and customer information.
- Admin-only order status updates.
- Validates allowed order status transitions.

## Technologies Used

- PHP
- Laravel 12
- MySQL 8
- Laravel Sanctum
- Eloquent ORM
- Form Requests
- API Resources
- Database Transactions
- Docker and Docker Compose
- Postman
- Git and GitHub

## Database Structure

The project uses the following main tables:

| Table | Purpose |
|---|---|
| users | Stores customers and admins |
| categories | Stores product categories |
| products | Stores products, prices, and stock |
| carts | Stores customer carts |
| cart_items | Stores products and quantities in carts |
| orders | Stores customer orders and their statuses |
| order_items | Stores purchased products and price snapshots |
| personal_access_tokens | Stores Sanctum API tokens |

### Main Relationships

- A user has one cart.
- A user has many orders.
- A category has many products.
- A product belongs to a category.
- A cart has many cart items.
- An order has many order items.

## Installation and Setup

### Requirements

- PHP
- Composer
- Docker Desktop
- Git
- Postman (for API testing)

### 1. Install Dependencies

```bash
composer install
```

### 2. Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows Command Prompt, you can use:

```cmd
copy .env.example .env
```

The project uses the following Docker database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=e-commerce
DB_USERNAME=sail
DB_PASSWORD=password
```

### 3. Start Docker Containers

```bash
docker compose up -d --build
```

### 4. Generate Application Key

```bash
docker compose exec laravel.test php artisan key:generate
```

### 5. Run Migrations and Seeders

```bash
docker compose exec laravel.test php artisan migrate --seed
```

The database seeder creates the initial admin account.

### 6. Access the API

The API is available at:

```text
http://localhost:8000/api
```

## Docker Commands

Start containers:

```bash
docker compose up -d
```

Stop containers:

```bash
docker compose down
```

View running containers:

```bash
docker compose ps
```

View application logs:

```bash
docker compose logs -f
```

Run Artisan commands:

```bash
docker compose exec laravel.test php artisan
```

## API Endpoints

All endpoints use the `/api` prefix.

### Authentication

| Method | Endpoint | Access |
|---|---|---|
| POST | `/register` | Public |
| POST | `/login` | Public |
| POST | `/logout` | Authenticated |
| POST | `/admin/register` | Admin |

### Categories

| Method | Endpoint | Access |
|---|---|---|
| GET | `/categories` | Public |
| GET | `/categories/{id}` | Public |
| POST | `/categories` | Admin |
| PUT/PATCH | `/categories/{id}` | Admin |
| DELETE | `/categories/{id}` | Admin |

### Products

| Method | Endpoint | Access |
|---|---|---|
| GET | `/products` | Public |
| GET | `/products/{id}` | Public |
| POST | `/products` | Admin |
| PUT/PATCH | `/products/{id}` | Admin |
| DELETE | `/products/{id}` | Admin |

### Shopping Cart

| Method | Endpoint | Access |
|---|---|---|
| GET | `/cart` | Authenticated Customer |
| POST | `/cart` | Authenticated Customer |
| PATCH | `/cart/{id}` | Authenticated Customer |
| DELETE | `/cart/{id}` | Authenticated Customer |

### Checkout

| Method | Endpoint | Access |
|---|---|---|
| POST | `/checkout` | Authenticated Customer |

### Customer Orders

| Method | Endpoint | Access |
|---|---|---|
| GET | `/orders` | Authenticated Customer |
| GET | `/orders/{id}` | Authenticated Customer |

### Admin Orders

| Method | Endpoint | Access |
|---|---|---|
| GET | `/admin/orders` | Admin |
| GET | `/admin/orders/{id}` | Admin |
| PATCH | `/admin/orders/{id}/status` | Admin |

## Order Status Workflow

The API supports the following order statuses:

- `pending`
- `processing`
- `shipped`
- `out_for_delivery`
- `delivered`
- `cancelled`

Allowed transitions:

- Pending → Processing or Cancelled
- Processing → Shipped or Cancelled
- Shipped → Out for Delivery
- Out for Delivery → Delivered
- Delivered and Cancelled are final statuses.

Invalid status transitions are rejected.

## Authentication

Protected endpoints require a Bearer Token generated through the login endpoint.

In Postman, use:

```text
Authorization: Bearer YOUR_ACCESS_TOKEN
```

The Postman collection uses a collection-level token variable to manage authentication during testing.

## API Response Format

The API uses a consistent JSON response structure.

Example:

```json
{
    "code": 200,
    "status": true,
    "message": "Products retrieved successfully",
    "data": []
}
```

## Security and Data Integrity

- Laravel Sanctum authentication.
- Role-based access control.
- Form Request validation.
- Database transactions for important operations.
- Row-level locking during cart and checkout operations.
- Stock validation before checkout.
- Soft deletion for products.
- Order item snapshots to preserve purchased product information.

## API Testing

The project includes a Postman collection located in:

```text
docs/E-commerce.postman_collection.json
```

Import this file into Postman to test the API endpoints.

## Author

**Youssef Sayyed**

Backend Developer

