# How to Run the POS SaaS Project

## ✅ Setup Complete!

The application key has been generated and the project is ready to run.

## Quick Start (3 Steps)

### 1. Configure Database in `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_saas_central
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 2. Create Database & Run Migrations
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE pos_saas_central;"

# Run migrations
php artisan migrate

# Seed roles and permissions
php artisan module:seed Auth
```

### 3. Start Server
```bash
php artisan serve
```

**API Available at:** `http://localhost:8000`

## Test API Endpoints

### Register User
```bash
POST http://localhost:8000/api/v1/auth/register
Content-Type: application/json

{
    "name": "Admin",
    "email": "admin@test.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### Login
```bash
POST http://localhost:8000/api/v1/auth/login
Content-Type: application/json

{
    "email": "admin@test.com",
    "password": "password123"
}
```

### Access Protected Routes
Use the token from login in Authorization header:
```
Authorization: Bearer YOUR_TOKEN_HERE
```

## Available API Endpoints

- **Auth**: `/api/v1/auth/register`, `/api/v1/auth/login`, `/api/v1/auth/logout`, `/api/v1/auth/me`
- **Products**: `/api/v1/products` (GET, POST, PUT, DELETE)
- **Sales**: `/api/v1/sales`, `/api/v1/sales/{id}/refund`, `/api/v1/sales/{id}/invoice`
- **Customers**: `/api/v1/customers` (CRUD)
- **Purchases**: `/api/v1/purchases` (GET, POST)
- **Suppliers**: `/api/v1/suppliers` (CRUD)
- **Stock**: `/api/v1/stock`, `/api/v1/stock/low-stock-alerts`

## Multi-Tenancy Setup (Optional)

1. Create tenant:
```bash
php artisan tinker
```
```php
$tenant = \Stancl\Tenancy\Database\Models\Tenant::create(['id' => 'test-tenant']);
$tenant->domains()->create(['domain' => 'test-tenant.localhost']);
exit
```

2. Add to hosts file (`C:\Windows\System32\drivers\etc\hosts`):
```
127.0.0.1 test-tenant.localhost
```

3. Run tenant migrations:
```bash
php artisan tenants:migrate
```

4. Access via subdomain:
```
http://test-tenant.localhost:8000/api/v1/products
```

## Troubleshooting

**If you get "Class not found" errors:**
```bash
php artisan optimize:clear
composer dump-autoload --no-scripts
```

**If routes don't work:**
```bash
php artisan route:clear
php artisan config:clear
```

**If database connection fails:**
- Check MySQL is running
- Verify `.env` credentials
- Ensure database exists

## Project Structure

```
Modules/
├── Auth/          # Authentication & Roles
├── Products/      # Products, Batches, Variants
├── Sales/         # Sales, Customers, Invoices
├── Purchases/     # Purchases, Suppliers
├── Stock/         # Stock Tracking
├── Reports/       # Reports Module
├── Subscription/  # Subscription Management
└── Settings/      # Company Settings
```

All modules follow RESTful API patterns with consistent response format:
```json
{
    "success": true,
    "data": [...]
}
```

