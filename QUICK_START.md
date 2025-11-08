# Quick Start Guide

## Quick Setup (5 Steps)

### 1. Configure Environment
```bash
# Copy .env file if it doesn't exist
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 2. Update .env Database Settings
Edit `.env` and set your MySQL credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_saas_central
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create Database
```bash
# Create the central database
mysql -u root -p -e "CREATE DATABASE pos_saas_central;"
```

### 4. Run Migrations & Seeders
```bash
# Run central database migrations
php artisan migrate

# Seed roles and permissions
php artisan module:seed Auth
```

### 5. Start Server
```bash
php artisan serve
```

Your API will be available at: **http://localhost:8000**

## Test the API

### Register a User
```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Admin User",
    "email": "admin@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Login
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123"
  }'
```

Save the `token` from the response, then use it:

### Get Products (Protected Route)
```bash
curl -X GET http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Available API Endpoints

### Authentication
- `POST /api/v1/auth/register` - Register new user
- `POST /api/v1/auth/login` - Login
- `POST /api/v1/auth/logout` - Logout (requires auth)
- `GET /api/v1/auth/me` - Get current user (requires auth)

### Products
- `GET /api/v1/products` - List products
- `POST /api/v1/products` - Create product
- `GET /api/v1/products/{id}` - Get product
- `PUT /api/v1/products/{id}` - Update product
- `DELETE /api/v1/products/{id}` - Delete product

### Sales
- `GET /api/v1/sales` - List sales
- `POST /api/v1/sales` - Create sale
- `GET /api/v1/sales/{id}` - Get sale
- `POST /api/v1/sales/{id}/refund` - Refund sale
- `GET /api/v1/sales/{id}/invoice` - Get invoice

### Customers
- `GET /api/v1/customers` - List customers
- `POST /api/v1/customers` - Create customer
- `GET /api/v1/customers/{id}` - Get customer
- `PUT /api/v1/customers/{id}` - Update customer
- `DELETE /api/v1/customers/{id}` - Delete customer

### Purchases
- `GET /api/v1/purchases` - List purchases
- `POST /api/v1/purchases` - Create purchase
- `GET /api/v1/purchases/{id}` - Get purchase

### Suppliers
- `GET /api/v1/suppliers` - List suppliers
- `POST /api/v1/suppliers` - Create supplier
- `GET /api/v1/suppliers/{id}` - Get supplier
- `PUT /api/v1/suppliers/{id}` - Update supplier
- `DELETE /api/v1/suppliers/{id}` - Delete supplier

### Stock
- `GET /api/v1/stock` - List stock batches
- `GET /api/v1/stock/low-stock-alerts` - Get low stock alerts
- `GET /api/v1/stock/product/{productId}` - Get product stock
- `GET /api/v1/stock/{id}` - Get batch details

## Multi-Tenancy Setup (Optional)

To test multi-tenancy with subdomains:

1. Create a tenant:
```bash
php artisan tinker
```
```php
$tenant = \Stancl\Tenancy\Database\Models\Tenant::create(['id' => 'test-tenant']);
$tenant->domains()->create(['domain' => 'test-tenant.localhost']);
exit
```

2. Add to hosts file:
   - Windows: `C:\Windows\System32\drivers\etc\hosts`
   - Linux/Mac: `/etc/hosts`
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

**Issue: Class not found errors**
```bash
composer dump-autoload --no-scripts
php artisan config:clear
php artisan route:clear
```

**Issue: Database connection failed**
- Check MySQL is running
- Verify `.env` database credentials
- Ensure database exists

**Issue: Routes not working**
```bash
php artisan route:clear
php artisan config:clear
composer dump-autoload
```

**Issue: Permission denied**
```bash
php artisan permission:cache-reset
php artisan module:seed Auth
```

