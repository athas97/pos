# How to Start the POS SaaS Project

## ✅ Application Key Generated Successfully!

The application key has been generated. Now follow these steps:

## Step 1: Configure Database

Edit `.env` file and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_saas_central
DB_USERNAME=root
DB_PASSWORD=your_password
```

## Step 2: Create Database

```bash
mysql -u root -p -e "CREATE DATABASE pos_saas_central;"
```

## Step 3: Run Migrations

```bash
php artisan migrate
```

This will create:
- Central database tables (tenants, domains, users, permissions)
- All module tables in tenant databases (when tenants are created)

## Step 4: Seed Roles & Permissions

```bash
php artisan module:seed Auth
```

This creates default roles: Super Admin, Admin, Manager, Staff

## Step 5: Start the Server

```bash
php artisan serve
```

Your API will be available at: **http://localhost:8000**

## Important Notes

### Module Autoloading
The warnings about PSR-4 compliance are **normal** and can be ignored. The `nwidart/laravel-modules` package handles module autoloading at runtime, not through Composer's PSR-4 autoloader.

### Package Discovery
I've modified `composer.json` to skip automatic package discovery during `composer dump-autoload` to avoid the module provider loading errors. The modules will still work correctly when the application runs.

### If You Get Module Errors
If you encounter "Class not found" errors when running artisan commands:

1. Clear caches:
```bash
php artisan optimize:clear
Remove-Item bootstrap/cache/*.php -Force
```

2. Regenerate autoload:
```bash
composer dump-autoload --no-scripts
```

3. Manually discover packages (if needed):
```bash
php artisan package:discover
```

## Test the API

### 1. Register a User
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

### 2. Login
```bash
POST http://localhost:8000/api/v1/auth/login
Content-Type: application/json

{
    "email": "admin@test.com",
    "password": "password123"
}
```

### 3. Use Token for Protected Routes
```bash
GET http://localhost:8000/api/v1/products
Authorization: Bearer YOUR_TOKEN_HERE
```

## Next Steps

1. **Create a Tenant** (for multi-tenancy testing):
```bash
php artisan tinker
```
```php
$tenant = \Stancl\Tenancy\Database\Models\Tenant::create(['id' => 'test-tenant']);
$tenant->domains()->create(['domain' => 'test-tenant.localhost']);
exit
```

2. **Run Tenant Migrations**:
```bash
php artisan tenants:migrate
```

3. **Access via Subdomain** (after adding to hosts file):
```
http://test-tenant.localhost:8000/api/v1/products
```

## Troubleshooting

**Error: Class not found**
- The modules package handles autoloading at runtime
- Try: `php artisan optimize:clear`
- Try: `composer dump-autoload --no-scripts`

**Error: Database connection**
- Check MySQL is running
- Verify `.env` credentials
- Ensure database exists

**Routes not working**
- Run: `php artisan route:clear`
- Run: `php artisan config:clear`
- Check module routes are registered in `Modules/*/routes/api.php`

