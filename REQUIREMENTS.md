# Laravel Admin Dashboard - Requirements & Documentation

## Project Overview
A Laravel 12 application with built-in authentication and an integrated Material Dashboard admin panel.

## System Requirements

### Server Requirements
- **PHP**: >= 8.2
- **Composer**: Latest version
- **Node.js**: >= 18.0 (for frontend assets)
- **MySQL**: >= 5.7 or MariaDB >= 10.2
- **Web Server**: Apache/Nginx (or use `php artisan serve` for development)

### PHP Extensions Required
```bash
# Required PHP extensions
php-bcmath
php-ctype
php-curl
php-dom
php-fileinfo
php-json
php-mbstring
php-openssl
php-pcre
php-pdo
php-tokenizer
php-xml
php-zip
php-mysql (or php-pdo-mysql)
```

## Dependencies

### Composer Dependencies (PHP)
```json
{
    "require": {
        "php": "^8.2",
        "laravel/framework": "^12.0",
        "laravel/tinker": "^2.10.1"
    },
    "require-dev": {
        "fakerphp/faker": "^1.23",
        "laravel/pail": "^1.2.2",
        "laravel/pint": "^1.24",
        "laravel/sail": "^1.41",
        "laravel/breeze": "^2.3.8",
        "mockery/mockery": "^1.6",
        "nunomaduro/collision": "^8.6",
        "phpunit/phpunit": "^11.5.3"
    }
}
```

### NPM Dependencies (Frontend)
```json
{
    "devDependencies": {
        "@tailwindcss/forms": "^0.5.2",
        "@tailwindcss/vite": "^4.0.0",
        "alpinejs": "^3.4.2",
        "autoprefixer": "^10.4.2",
        "axios": "^1.11.0",
        "concurrently": "^9.0.1",
        "laravel-vite-plugin": "^2.0.0",
        "postcss": "^8.4.31",
        "tailwindcss": "^3.1.0",
        "vite": "^7.0.7"
    }
}
```

### CDN Dependencies (Material Dashboard)
```html
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
```

## Installation Commands

### 1. Initial Setup
```bash
# Create Laravel project (if starting fresh)
composer create-project laravel/laravel admin-dashboard

# Navigate to project directory
cd admin-dashboard

# Install Laravel Breeze for authentication
composer require laravel/breeze --dev

# Install Breeze scaffolding
php artisan breeze:install blade
```

### 2. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_dashboard
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Database Setup
```bash
# Create database (MySQL)
mysql -u root -p -e "CREATE DATABASE admin_dashboard;"

# Run migrations
php artisan migrate

# Create test user (optional)
php artisan tinker
# Then run: App\Models\User::create(['name' => 'Admin User', 'email' => 'admin@example.com', 'password' => bcrypt('password'), 'email_verified_at' => now()]);
```

### 4. Frontend Assets (Optional - if Node.js is available)
```bash
# Install Node dependencies
npm install --legacy-peer-deps

# Build assets
npm run build

# Or run in development mode
npm run dev
```

### 5. Start Development Server
```bash
# Start Laravel development server
php artisan serve

# Or specify host and port
php artisan serve --host=0.0.0.0 --port=8000
```

## Project Structure

```
admin-dashboard/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   └── Auth/
│   │   │       └── AuthenticatedSessionController.php
│   │   └── Requests/
│   └── Models/
│       └── User.php
├── config/
├── database/
│   ├── migrations/
│   └── database.sqlite (if using SQLite)
├── public/
│   └── assets/ (Material Dashboard assets)
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   │   └── dashboard.blade.php
│   │   ├── auth/ (Breeze authentication views)
│   │   ├── layouts/
│   │   │   ├── app.blade.php
│   │   │   ├── guest.blade.php
│   │   │   ├── material.blade.php
│   │   │   └── navigation.blade.php
│   │   └── components/ (Breeze components)
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   └── auth.php
├── storage/
├── tests/
├── vendor/
├── .env
├── .env.example
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
├── vite.config.js
└── artisan
```

## Key Features Implemented

### Authentication System
- **Laravel Breeze**: Complete authentication scaffolding
- **Routes**: Login, register, logout, password reset
- **Middleware**: Authentication and email verification
- **Redirect**: Automatic redirect to `/admin/dashboard` after login

### Admin Dashboard
- **Material Design**: Custom Material Dashboard layout
- **Responsive**: Mobile-friendly sidebar and navigation
- **Statistics**: User count and system metrics
- **Components**: Cards, charts placeholders, activity feeds
- **Navigation**: Sidebar with menu items and user dropdown

### Database Schema
- **Users Table**: Standard Laravel user authentication
- **Cache Table**: Application caching
- **Jobs Table**: Queue job management
- **Sessions Table**: User session management

## Configuration Files

### .env Configuration
```env
APP_NAME=AdminDashboard
APP_ENV=local
APP_KEY=base64:your_generated_key
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_dashboard
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Routes Configuration
```php
// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Protected admin routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

// Authentication routes (from Breeze)
require __DIR__.'/auth.php';
```

## Testing Credentials
- **Email**: admin@example.com
- **Password**: password

## Access URLs
- **Home**: http://localhost:8000
- **Login**: http://localhost:8000/login
- **Register**: http://localhost:8000/register
- **Admin Dashboard**: http://localhost:8000/admin/dashboard (requires authentication)

## Troubleshooting

### Common Issues
1. **Port already in use**: Change port with `php artisan serve --port=8001`
2. **Database connection**: Verify MySQL credentials in `.env`
3. **Permission issues**: Ensure proper file permissions on `storage/` and `bootstrap/cache/`
4. **Node.js issues**: Use `--legacy-peer-deps` flag or update Node.js version

### Development Commands
```bash
# Clear application cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Generate optimized autoloader
composer dump-autoload

# Run tests
php artisan test

# Check application status
php artisan about
```

## Production Deployment

### Server Requirements
- PHP 8.2+
- MySQL 5.7+
- Web server (Apache/Nginx)
- SSL certificate (recommended)

### Deployment Steps
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Set up web server virtual host
7. Configure SSL certificate

## Support & Maintenance

### Regular Maintenance
- Update dependencies: `composer update`
- Clear caches: `php artisan optimize:clear`
- Backup database regularly
- Monitor application logs

### Security Considerations
- Keep Laravel and dependencies updated
- Use strong passwords
- Enable HTTPS in production
- Regular security audits
- Database backup strategy

---

**Created**: October 2024  
**Laravel Version**: 12.x  
**PHP Version**: 8.2+  
**Database**: MySQL 5.7+




