# Statamic Automatic Routing with Blade Templates - Working Configuration

## Overview

Successfully configured Statamic to use **automatic routing** with **Blade templates** (not Antlers). All routing is handled by Statamic natively - no manual routes needed in `routes/web.php`.

## Configuration Details

### Collection Configuration

**Database Entry** (collections table):
```json
{
  "handle": "pages",
  "title": "Pages",
  "settings": {
    "routes": "{slug}",
    "template": "page",
    "layout": "layout",
    "dated": false,
    "slugs": true,
    "default_status": true
  }
}
```

**Key Settings:**
- `"routes": "{slug}"` - Route pattern for all entries in this collection
- `"template": "page"` - Default template name
- `"layout": "layout"` - Default layout name

### Entry Configuration

**Database Entry** (entries table):
```json
{
  "id": 1,
  "slug": "home",
  "uri": "/home",
  "collection": "pages",
  "blueprint": "page",
  "data": {
    "title": "Homepage",
    "content": "Welcome to the Lie After Lie homepage..."
  }
}
```

**Key Fields:**
- `slug`: "home" - URL slug for the entry
- `uri`: "/home" - Full URI path (auto-generated with leading slash)
- `data.template`: Can override default template per entry

### Routes Configuration

**File**: `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

// No manual routes needed for Statamic pages!
// Statamic's automatic routing handles /{slug} patterns
```

**Important**: Keep `routes/web.php` minimal - Statamic handles all content routing automatically.

### Blade Templates

**Layout**: `resources/views/layout.blade.php`
```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <div class="min-h-screen">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-gray-900">
                    {{ config('app.name') }}
                </h1>
            </div>
        </header>

        <main class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
```

**Page Template**: `resources/views/templates/page.blade.php`
```blade
@extends('layout')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-semibold mb-4">{{ $title }}</h2>
        <div class="prose max-w-none">
            {!! nl2br(e($content)) !!}
        </div>
    </div>
</div>
@endsection
```

## How It Works

### Request Flow

1. **User visits** `/home`
2. **Statamic routing** matches request against collection routes
3. **Entry lookup** finds entry with `uri="/home"` in database
4. **Template resolution** loads `resources/views/templates/page.blade.php`
5. **Layout resolution** wraps content with `resources/views/layout.blade.php`
6. **Data binding** passes entry data (`$title`, `$content`) to template
7. **Response** rendered with full Blade functionality

### Automatic Features

- **Route Generation**: URIs auto-generated from slugs and collection route pattern
- **Template Resolution**: Blade templates loaded automatically from `resources/views/templates/`
- **Layout Inheritance**: Layout specified in collection settings applied automatically
- **Data Binding**: Entry data available as template variables
- **Cache Integration**: Statamic Stache caches routes and entries

## Configuration via Statamic CP

### Access Collection Settings

1. **Login**: http://localhost:8000/cp (admin@admin.com / admin)
2. **Navigate**: Collections → Pages
3. **Edit Collection**: Click gear icon → Edit Collection
4. **Configure Route**: Set "Route" field to `{slug}` or custom pattern
5. **Set Template**: Specify default template name (e.g., "page")
6. **Set Layout**: Specify default layout name (e.g., "layout")
7. **Save**: Changes apply immediately to all entries

### Creating New Pages

**Via CP**:
1. Collections → Pages → Create Entry
2. Fill in Title and Content
3. Set Slug (determines URL: `/{slug}`)
4. Optionally override template/layout
5. Save & Publish

**Via Database**:
```sql
INSERT INTO entries (site, published, slug, uri, collection, blueprint, data, created_at, updated_at)
VALUES (
    'default',
    1,
    'about',
    '/about',
    'pages',
    'page',
    '{"title":"About Us","content":"This is the about page content."}',
    NOW(),
    NOW()
);
```

**Result**: Automatically accessible at http://localhost:8000/about

## Route Patterns

### Available Placeholders

| Pattern | Example Entry | Generated URI |
|---------|---------------|---------------|
| `{slug}` | slug: "about" | `/about` |
| `blog/{slug}` | slug: "my-post" | `/blog/my-post` |
| `{year}/{slug}` | slug: "post", date: 2024 | `/2024/post` |
| `{parent_uri}/{slug}` | Nested structure | `/parent/child` |

### Multiple Collections

```json
{
  "pages": {"routes": "{slug}"},
  "blog": {"routes": "blog/{slug}"},
  "news": {"routes": "news/{year}/{month}/{slug}"}
}
```

## Template Variables

### Available in Blade Templates

From Statamic entry data:
```blade
{{ $title }}           # Entry title
{{ $content }}         # Entry content
{{ $slug }}            # Entry slug
{{ $id }}              # Entry ID
{{ $uri }}             # Entry URI
{{ $published }}       # Published status
```

Custom fields from entry data:
```blade
{{ $seo_title ?? $title }}
{{ $meta_description }}
{{ $hero_image }}
```

## Blade vs Antlers

### Why Blade Works

**Statamic is template-engine agnostic**:
- Views in `resources/views/` use Blade by default
- Antlers only used if views are in `resources/views/` with `.antlers.html` extension
- Standard `.blade.php` files work seamlessly with Statamic routing

**Template Resolution Order**:
1. Check for `resources/views/templates/{template}.antlers.html`
2. Check for `resources/views/templates/{template}.blade.php` ← **Our approach**
3. Fall back to default template

### Advantages of Blade

- **Laravel Native**: Full Laravel ecosystem integration
- **Vite Support**: `@vite()` directive for asset management
- **Components**: Laravel Blade components and includes
- **IDE Support**: Better autocompletion and debugging
- **Familiarity**: Laravel developers already know Blade

### When to Use Antlers

- Content editor-managed templates
- Simpler content-focused sites
- Need Statamic-specific template features
- Non-Laravel developer maintenance

## Troubleshooting

### Page Shows 404

**Check 1**: Verify entry exists
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT id, slug, uri, published FROM entries WHERE slug='home';
"
```

**Check 2**: Verify URI has leading slash
```sql
# URI should be '/home', not 'home'
UPDATE entries SET uri='/home' WHERE slug='home';
```

**Check 3**: Clear Statamic cache
```bash
docker exec lie-after-lie-app php artisan statamic:stache:clear
docker exec lie-after-lie-app php artisan cache:clear
```

**Check 4**: Verify routes enabled
```php
# config/statamic/routes.php
'enabled' => true,
```

### Template Not Found

**Error**: `View [templates.page] not found`

**Solution**: Verify template file exists
```bash
ls -la resources/views/templates/page.blade.php
```

**Create if missing**:
```bash
mkdir -p resources/views/templates
# Then create page.blade.php with content
```

### Styles Not Loading

**Check 1**: Verify Vite is running
```bash
docker compose ps node
```

**Check 2**: Check browser console for 404s

**Check 3**: Ensure layout includes Vite directive
```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

### Manual Routes Interfering

**Problem**: Custom routes in `routes/web.php` override Statamic routing

**Solution**: Comment out or remove manual catch-all routes
```php
// WRONG - interferes with Statamic:
// Route::get('/{slug}', function ($slug) { ... });

// RIGHT - let Statamic handle content routing
```

## Testing URLs

- **Homepage**: http://localhost:8000/home
- **Statamic CP**: http://localhost:8000/cp
- **Route List**: `docker exec lie-after-lie-app php artisan route:list`

## Database Structure

### Collections Table
```sql
CREATE TABLE collections (
    handle VARCHAR(255) PRIMARY KEY,
    title VARCHAR(255),
    settings JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Entries Table
```sql
CREATE TABLE entries (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    site VARCHAR(255) NOT NULL,
    origin_id BIGINT UNSIGNED NULL,
    published TINYINT(1) DEFAULT 1,
    slug VARCHAR(255),
    uri VARCHAR(255),
    collection VARCHAR(255) NOT NULL,
    blueprint VARCHAR(30),
    data JSON NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## Related Configuration Files

- `config/statamic/routes.php` - Statamic routing configuration
- `config/statamic/eloquent-driver.php` - Database driver settings
- `config/statamic/system.php` - System-wide Statamic settings
- `routes/web.php` - Laravel routes (keep minimal for Statamic)

## Key Takeaways

✅ **Automatic Routing**: Statamic handles all content routing - no manual routes needed
✅ **Blade Templates**: Standard Laravel Blade works seamlessly with Statamic
✅ **Database Storage**: All content in MySQL, not flat files
✅ **Control Panel**: Full CMS interface for content management
✅ **Clean Architecture**: Separation of concerns between content routing and app routing

## Production Considerations

### Performance
- Enable Statamic static caching for better performance
- Use Laravel cache driver (Redis/Memcached) for production
- Consider CDN for static assets

### Security
- Disable CP access on production if not needed
- Use strong passwords and 2FA for CP users
- Keep Statamic and dependencies updated

### Deployment
- Run `php artisan statamic:stache:warm` after deployment
- Ensure database migrations are up to date
- Configure proper cache drivers

---

**Status**: ✅ Fully operational with automatic routing
**Template Engine**: Blade (Laravel standard)
**Storage**: MySQL Database
**Route Management**: Statamic Native (no manual routes)
