# How to Run the POS SaaS Project

## Quick Start (Step-by-Step)

### Step 1: Setup Environment
```bash
# If .env doesn't exist, copy from example
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 2: Configure Database in .env
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_saas_central
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 3: Create Database
```bash
# Using MySQL command line
mysql -u root -p -e "CREATE DATABASE pos_saas_central;"
```

### Step 4: Fix Autoload Issue (One-time)
The modules need to be loaded properly. Run:
```bash
# Clear all caches
Remove-Item bootstrap/cache/*.php -Force

# Regenerate autoload
composer dump-autoload --no-scripts

# Now run package discovery manually
php artisan package:discover --ansi
```

If you still get errors, temporarily disable module providers in `Modules/*/module.json` files by setting `"providers": []`, then re-enable after first run.

### Step 5: Run Migrations
```bash
php artisan migrate
```

### Step 6: Seed Roles & Permissions
```bash
php artisan module:seed Auth
```

### Step 7: Start Server
```bash
php artisan serve
```

Access at: **http://localhost:8000**

## Test API Endpoints

### 1. Register User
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

## Alternative: Run Without Module Auto-Discovery

If you continue having issues, you can temporarily disable module auto-discovery:

1. Edit `config/modules.php` and set:
```php
'auto-discover' => [
    'migrations' => false,
    // ...
],
```

2. Manually register modules in `bootstrap/app.php` or create a service provider.

## Troubleshooting

**Error: Class not found**
- Run: `composer dump-autoload --no-scripts`
- Delete: `bootstrap/cache/*.php`
- Try: `php artisan optimize:clear`

**Database connection error**
- Check MySQL is running
- Verify `.env` credentials
- Ensure database exists

**Routes not working**
- Run: `php artisan route:clear`
- Run: `php artisan config:clear`
- Check module routes are registered

## Production Setup

1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Configure web server (Nginx/Apache)
5. Set up SSL

