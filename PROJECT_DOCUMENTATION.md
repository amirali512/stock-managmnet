# Admin Dashboard - Laravel 12 with Spatie Permissions & Product CRUD

## 🚀 Project Overview

This is a comprehensive Laravel 12 admin dashboard application with:
- **Authentication System** (Laravel Breeze)
- **Role-Based Access Control** (Spatie Laravel Permission)
- **Product Management CRUD** with Material Design UI
- **Beautiful Material Dashboard** interface
- **File Upload Support** for product images

## 📋 Features Implemented

### ✅ Authentication & Authorization
- Laravel Breeze authentication system
- Beautiful Material Design login/register pages
- Role-based permissions using Spatie Laravel Permission
- Three user roles: Admin, Manager, User

### ✅ Product Management System
- Complete CRUD operations for products
- Product fields: name, description, price, stock, SKU, category, image, status
- Search and filter functionality
- Image upload with preview
- Stock level indicators
- Material Design UI components

### ✅ User Roles & Permissions
- **Admin**: Full access to all features
- **Manager**: Can view and create products, view users
- **User**: Can only view products

### ✅ Material Dashboard UI
- Responsive Material Design interface
- Sidebar navigation with active states
- Beautiful cards and components
- Toast notifications
- Mobile-friendly design

## 🛠️ Technical Stack

- **Backend**: Laravel 12
- **Frontend**: Material Design, Bootstrap 5, Font Awesome
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Permissions**: Spatie Laravel Permission
- **File Storage**: Laravel Storage with symbolic links

## 📁 Project Structure

```
admin-dashboard/
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminController.php
│   │   └── ProductController.php
│   └── Models/
│       ├── User.php (with HasRoles trait)
│       └── Product.php
├── database/
│   ├── migrations/
│   │   ├── create_permission_tables.php
│   │   └── create_products_table.php
│   └── seeders/
│       ├── RolePermissionSeeder.php
│       └── ProductSeeder.php
├── resources/views/
│   ├── layouts/
│   │   └── material.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   └── products/
│   │       ├── index.blade.php
│   │       ├── create.blade.php
│   │       ├── edit.blade.php
│   │       └── show.blade.php
│   └── auth/
│       ├── login.blade.php
│       └── register.blade.php
└── routes/
    └── web.php
```

## 🔧 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- MySQL
- Node.js (for frontend assets)

### Installation Steps

1. **Clone and Install Dependencies**
```bash
cd /var/www/projects/admin-dashboard
composer install
```

2. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Configuration**
Update `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_dashboard
DB_USERNAME=root
DB_PASSWORD=root
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Seed Database**
```bash
php artisan db:seed --class=RolePermissionSeeder
php artisan db:seed --class=ProductSeeder
```

6. **Create Storage Link**
```bash
php artisan storage:link
```

7. **Start Development Server**
```bash
php artisan serve --port=8001
```

## 👥 Default Users

The system comes with pre-configured users:

| Email | Password | Role | Permissions |
|-------|----------|------|-------------|
| admin@example.com | password | Admin | Full access |
| manager@example.com | password | Manager | View/Create products, View users |
| user@example.com | password | User | View products only |

## 🎯 Available Routes

### Public Routes
- `/` - Welcome page
- `/login` - Login page
- `/register` - Registration page

### Protected Routes (Requires Authentication)
- `/admin/dashboard` - Admin dashboard
- `/products` - Product listing (with search/filter)
- `/products/create` - Create new product
- `/products/{id}` - View product details
- `/products/{id}/edit` - Edit product
- `/products/{id}` (DELETE) - Delete product

## 🔐 Permissions System

### Product Permissions
- `view products` - Can view product list and details
- `create products` - Can create new products
- `edit products` - Can edit existing products
- `delete products` - Can delete products

### User Permissions
- `view users` - Can view user list
- `create users` - Can create new users
- `edit users` - Can edit existing users
- `delete users` - Can delete users

### Role Permissions
- `view roles` - Can view role list
- `create roles` - Can create new roles
- `edit roles` - Can edit existing roles
- `delete roles` - Can delete roles

## 📊 Product Management Features

### Product Fields
- **Name**: Product name (required)
- **Description**: Product description (optional)
- **Price**: Product price in decimal format (required)
- **Stock Quantity**: Available stock (required)
- **SKU**: Unique product identifier (required)
- **Category**: Product category (optional)
- **Image**: Product image upload (optional)
- **Status**: Active/Inactive toggle

### Advanced Features
- **Search**: Search by name, SKU, or category
- **Filtering**: Filter by category and status
- **Pagination**: 10 products per page
- **Image Upload**: Support for JPEG, PNG, JPG, GIF (max 2MB)
- **Stock Alerts**: Visual indicators for low stock (≤10 items)
- **Formatted Prices**: Automatic currency formatting
- **Auto SKU Generation**: SKU auto-generated from product name

## 🎨 UI/UX Features

### Material Design Components
- Responsive sidebar navigation
- Material cards with shadows
- Gradient backgrounds
- Icon integration (Material Icons + Font Awesome)
- Toast notifications
- Form validation with error messages
- Image preview functionality
- Loading states and transitions

### Responsive Design
- Mobile-first approach
- Collapsible sidebar on mobile
- Responsive tables and forms
- Touch-friendly interface

## 🚀 Usage Examples

### Creating a Product
1. Login as admin or manager
2. Navigate to Products → Add New Product
3. Fill in product details
4. Upload image (optional)
5. Set active status
6. Save product

### Managing Permissions
```php
// Check if user can view products
@can('view products')
    <a href="{{ route('products.index') }}">View Products</a>
@endcan

// Check if user can create products
@can('create products')
    <a href="{{ route('products.create') }}">Add Product</a>
@endcan
```

### Programmatic Permission Checks
```php
// In controllers
if (auth()->user()->can('edit products')) {
    // Allow editing
}

// In blade templates
@can('delete products')
    <button>Delete</button>
@endcan
```

## 🔧 Customization

### Adding New Permissions
1. Add permission to `RolePermissionSeeder.php`
2. Run seeder: `php artisan db:seed --class=RolePermissionSeeder`
3. Use in controllers: `$this->middleware('permission:new permission')`

### Adding New Product Fields
1. Create migration: `php artisan make:migration add_field_to_products_table`
2. Update Product model `$fillable` array
3. Update ProductController validation rules
4. Update create/edit forms

### Customizing UI
- Modify `resources/views/layouts/material.blade.php` for layout changes
- Update individual view files in `resources/views/admin/products/`
- Customize CSS in the `<style>` sections of blade files

## 🐛 Troubleshooting

### Common Issues

1. **Storage Link Not Working**
```bash
php artisan storage:link
```

2. **Permission Denied Errors**
- Ensure user has correct role assigned
- Check middleware in controllers
- Verify permissions exist in database

3. **Image Upload Issues**
- Check storage link exists
- Verify file permissions on storage directory
- Ensure image meets size/format requirements

4. **Route Not Found**
```bash
php artisan route:clear
php artisan config:clear
```

## 📈 Future Enhancements

- [ ] User management CRUD
- [ ] Role management interface
- [ ] Product categories management
- [ ] Inventory tracking
- [ ] Order management system
- [ ] Reports and analytics
- [ ] API endpoints
- [ ] Multi-language support
- [ ] Advanced search with filters
- [ ] Bulk operations for products

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

---

**Built with ❤️ using Laravel 12, Spatie Permissions, and Material Design**




