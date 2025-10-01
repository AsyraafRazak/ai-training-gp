# Laravel 12 Setup Guide

## 🎉 Installation Complete!

Laravel 12 has been successfully installed in your XAMPP environment. Here's everything you need to know:

## 📁 Project Structure

Your Laravel application is now set up in the root directory (`c:\XAMPP\htdocs\ai-training-gp\`) with the following structure:

```
ai-training-gp/
├── app/                 # Application logic (Models, Controllers, etc.)
├── bootstrap/           # Framework bootstrap files
├── config/              # Configuration files
├── database/            # Database files and migrations
├── docs/               # Your original documentation files
├── public/             # Public web directory (Document root)
├── resources/          # Views, assets, language files
├── routes/             # Application routes
├── storage/            # Logs, cache, compiled files
├── tests/              # Test files
├── vendor/             # Composer dependencies
├── .env                # Environment configuration
├── artisan             # Laravel command-line tool
├── composer.json       # PHP dependencies
└── package.json        # Node.js dependencies
```

## 🚀 Getting Started

### Starting the Development Server

To start your Laravel application:

```powershell
php artisan serve
```

Your application will be available at: **http://127.0.0.1:8000**

### Key Information

- **Laravel Version**: 12.32.5
- **PHP Version**: 8.2.12 (Compatible with Laravel 12 requirements)
- **Database**: SQLite (default) - Located at `database/database.sqlite`
- **Environment**: Development (.env configured for local development)

## 🗄️ Database Configuration

### Current Setup (SQLite)
The application is currently configured to use SQLite, which is perfect for development:
- No additional setup required
- Database file: `database/database.sqlite`
- Migrations already run successfully

### Switching to MySQL (XAMPP)
If you want to use MySQL with XAMPP instead:

1. Start XAMPP and ensure MySQL is running
2. Create a database named `ai_training_gp` in phpMyAdmin
3. Edit `.env` file and update these lines:

```env
# Comment out SQLite
# DB_CONNECTION=sqlite

# Uncomment and use MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_training_gp
DB_USERNAME=root
DB_PASSWORD=
```

4. Run migrations: `php artisan migrate`

## 🎨 Frontend Assets

Frontend assets are managed with Vite:

- **Development**: `npm run dev` (Hot reloading)
- **Production**: `npm run build` (Already built)
- **Assets location**: `resources/js/` and `resources/css/`

## 🛠️ Common Artisan Commands

```powershell
# View all available commands
php artisan list

# Create a new controller
php artisan make:controller UserController

# Create a new model
php artisan make:model Post

# Create a migration
php artisan make:migration create_posts_table

# Run migrations
php artisan migrate

# Create a seeder
php artisan make:seeder UserSeeder

# Clear application cache
php artisan cache:clear

# Clear configuration cache
php artisan config:clear

# Generate application key (already done)
php artisan key:generate
```

## 📝 Development Workflow

1. **Start the server**: `php artisan serve`
2. **Watch assets** (in another terminal): `npm run dev`
3. **Make changes** to your code
4. **View changes** at http://127.0.0.1:8000

## 🔧 Configuration

### Environment Variables
Key settings in `.env`:
- `APP_URL=http://localhost:8000` - Your application URL
- `APP_DEBUG=true` - Debug mode (turn off in production)
- `APP_ENV=local` - Environment type

### Laravel Features Included
- ✅ Eloquent ORM
- ✅ Blade Templating Engine
- ✅ Laravel Mix/Vite for asset compilation
- ✅ Authentication scaffolding ready
- ✅ Database migrations system
- ✅ Artisan CLI tool
- ✅ PHPUnit testing framework
- ✅ Laravel Pint (code style fixer)

## 🧪 Testing

Run tests with:
```powershell
php artisan test
```

Or with PHPUnit directly:
```powershell
./vendor/bin/phpunit
```

## 📚 Next Steps

1. **Learn Laravel**: Visit [Laravel Documentation](https://laravel.com/docs/12.x)
2. **Build your first route**: Edit `routes/web.php`
3. **Create your first view**: Add files to `resources/views/`
4. **Build your first controller**: Use `php artisan make:controller`

## 🆘 Troubleshooting

### Common Issues

1. **Permission Issues**: Ensure `storage/` and `bootstrap/cache/` are writable
2. **Environment Issues**: Run `php artisan config:clear` after changing `.env`
3. **Composer Issues**: Run `composer install` if vendor directory is missing
4. **NPM Issues**: Run `npm install` if node_modules directory is missing

### Helpful Commands

```powershell
# Clear all caches
php artisan optimize:clear

# Regenerate autoload files
composer dump-autoload

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

## 🎯 Current Status

- ✅ Laravel 12.32.5 installed
- ✅ Dependencies installed
- ✅ Database configured (SQLite)
- ✅ Migrations run
- ✅ Assets compiled
- ✅ Development server ready
- ✅ Environment configured for XAMPP

Your Laravel 12 application is ready for development! 🚀
