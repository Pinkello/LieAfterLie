# Getting Started with Lie After Lie

## Initial Setup (First Time)

### Using Docker (Recommended)

1. **Clone and setup**
```bash
git clone https://github.com/Pinkello/LieAfterLie.git
cd LieAfterLie
```

2. **Configure environment**
```bash
# Copy Docker environment file
cp .env.docker .env

# OR manually update .env with Docker settings:
# DB_HOST=db (instead of 127.0.0.1)
# REDIS_HOST=redis
# SESSION_DRIVER=redis
# CACHE_STORE=redis
# QUEUE_CONNECTION=redis
```

3. **Start services**
```bash
docker-compose up -d
```

4. **Setup application**
```bash
# Enter app container
docker exec -it lie-after-lie-app bash

# Inside container:
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed  # Optional: seed lie categories

# Exit container
exit
```

5. **Access the app**
- Application: http://localhost:8000
- Frontend (Vite): http://localhost:5173

### Without Docker

1. **Prerequisites**
- PHP 8.4+ with extensions: pdo_mysql, mbstring, xml, gd, zip
- MySQL 8.0
- Redis
- Node.js 20+
- Composer

2. **Install and configure**
```bash
git clone https://github.com/Pinkello/LieAfterLie.git
cd LieAfterLie

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure .env for local MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_DATABASE=lie_after_lie
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Create database
mysql -u root -p -e "CREATE DATABASE lie_after_lie;"

# Run migrations
php artisan migrate
php artisan db:seed  # Optional
```

3. **Run development servers**
```bash
# Terminal 1: Laravel
php artisan serve

# Terminal 2: Vite
npm run dev
```

## Daily Development Workflow

### With Docker

```bash
# Start services
docker-compose up -d

# View logs
docker-compose logs -f

# Stop services
docker-compose down

# Rebuild containers (after Dockerfile changes)
docker-compose up -d --build
```

### Without Docker

```bash
# Terminal 1: Laravel
php artisan serve

# Terminal 2: Vite
npm run dev

# Terminal 3: Queue worker (when needed)
php artisan queue:work
```

## Common Tasks

### Database Operations

```bash
# Fresh migration (drops all tables)
php artisan migrate:fresh

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_table_name

# Rollback last migration
php artisan migrate:rollback
```

### Creating New Features

```bash
# Create model with migration, factory, seeder, controller
php artisan make:model ModelName -mcfs

# Create controller
php artisan make:controller Api/ControllerName

# Create request validation
php artisan make:request RequestName

# Create service class
php artisan make:service ServiceName
```

### Frontend Development

```bash
# Install new npm package
npm install package-name

# Build for production
npm run build

# Type checking (if TypeScript added)
npm run type-check
```

### Clearing Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter TestName

# With coverage
php artisan test --coverage
```

## Troubleshooting

### Docker Issues

**Problem**: "Port 3306 already in use"
```bash
# Stop local MySQL or change port in docker-compose.yml
docker-compose down
# Edit docker-compose.yml: "3307:3306"
docker-compose up -d
```

**Problem**: "Permission denied" errors
```bash
# Fix permissions
sudo chown -R $USER:$USER storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

**Problem**: Can't connect to database from container
```bash
# Check if db container is running
docker-compose ps

# Check db logs
docker-compose logs db

# Recreate containers
docker-compose down
docker-compose up -d
```

### General Issues

**Problem**: "Class not found" errors
```bash
composer dump-autoload
```

**Problem**: Vue components not hot-reloading
```bash
# Restart Vite
# Ctrl+C in Vite terminal
npm run dev
```

**Problem**: CSRF token mismatch
```bash
php artisan cache:clear
php artisan config:clear
# Refresh browser
```

**Problem**: Routes not working
```bash
php artisan route:cache
# OR
php artisan route:clear
```

## Project Structure Quick Reference

```
app/
├── Models/              # Eloquent models (Lie, Vote, Comment, etc.)
├── Http/
│   └── Controllers/Api/ # API endpoints
├── Services/            # Business logic layer
└── Repositories/        # Data access layer

resources/
├── js/
│   ├── components/      # Vue components
│   │   ├── lie/        # Private diary components
│   │   ├── feed/       # Public feed components
│   │   ├── analytics/  # Dashboard components
│   │   └── auth/       # Login/Register
│   ├── pages/          # Page-level components
│   ├── stores/         # Pinia state management
│   └── composables/    # Reusable Vue logic
└── views/              # Blade templates

database/
├── migrations/         # Database schema
└── seeders/           # Sample data

routes/
├── api.php            # API routes
└── web.php            # Web routes
```

## Next Steps

1. **Read the README.md** for full project overview
2. **Review database schema** in `database/migrations/`
3. **Explore Vue components** structure in `resources/js/`
4. **Check API routes** in `routes/api.php`
5. **Start building features** from the MVP checklist

## Useful Links

- Laravel Docs: https://laravel.com/docs/12.x
- Vue 3 Docs: https://vuejs.org/guide/
- Statamic Docs: https://statamic.dev/
- Tailwind CSS: https://tailwindcss.com/docs
- Chart.js: https://www.chartjs.org/docs/

## Need Help?

- Check Laravel logs: `storage/logs/laravel.log`
- Check Docker logs: `docker-compose logs -f`
- Review error messages carefully
- Google specific error messages
- Check GitHub issues

Happy coding! 🎭
