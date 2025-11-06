# Pages Collection - Complete Setup Guide

## Overview

Successfully created a database-backed "Pages" collection in Statamic using Blade templates (not Antlers), with automatic routing for all pages.

## What Was Implemented

### ✅ Database Storage
All Statamic content stored in MySQL database:
- Collections configuration
- Entry content (pages)
- Blueprint definitions
All managed through **Statamic Control Panel** - no file editing required!

### ✅ Pages Collection
- **Handle**: `pages`
- **Route**: `/{slug}` - All pages accessible at their slug URL
- **Template**: Blade (not Antlers) - uses standard Laravel Blade templates
- **Blueprint**: Simple page structure with title and content fields

### ✅ Homepage Entry
- **URL**: http://localhost:8000/home
- **Slug**: `home`
- **Editable via**: Statamic CP at http://localhost:8000/cp

## Architecture

### Why We Use Manual Routing

Statamic has automatic routing, but by default it uses Antlers templates. Since we want to use **Blade templates** (standard Laravel templates), we implemented a catch-all route in `routes/web.php` that:

1. Catches any URL pattern `/{slug}`
2. Queries the database for a matching page entry
3. Renders using Blade template specified in the entry

This gives us:
- Full Blade template functionality (includes, components, Vite assets)
- Database-backed content management via Statamic CP
- Laravel-style templating instead of Antlers syntax

### Route Configuration

**File**: `routes/web.php`

```php
Route::get('/{slug}', function ($slug) {
    $entry = Entry::query()
        ->where('collection', 'pages')
        ->where('slug', $slug)
        ->first();

    if (!$entry) {
        abort(404);
    }

    return view('templates.' . $entry->get('template', 'page'), [
        'title' => $entry->get('title'),
        'content' => $entry->get('content'),
    ]);
})->where('slug', '[a-zA-Z0-9\-]+');
```

**How it works:**
- `Entry::query()` - Queries the `entries` table in MySQL
- `->where('collection', 'pages')` - Filters to pages collection only
- `->where('slug', $slug)` - Matches the URL slug
- `view('templates.page')` - Renders Blade template at `resources/views/templates/page.blade.php`
- Template name comes from database: `$entry->get('template', 'page')`

## File Structure

```
resources/views/
├── layout.blade.php              # Main layout (header, Vite assets)
└── templates/
    └── page.blade.php            # Page template (extends layout)
```

### Layout Template
**File**: `resources/views/layout.blade.php`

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

### Page Template
**File**: `resources/views/templates/page.blade.php`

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

## Managing Content

### Via Statamic Control Panel (Recommended)

1. **Access CP**: http://localhost:8000/cp
   - Email: admin@admin.com
   - Password: admin

2. **View Collections**:
   - Click "Collections" in sidebar
   - Click "Pages" collection

3. **Edit Homepage**:
   - Click on "Homepage" entry
   - Modify "Title" and "Content" fields
   - Click "Save"

4. **Create New Page**:
   - Click "Create Entry" button
   - Fill in Title and Content
   - Set Slug (becomes the URL: `/{slug}`)
   - Click "Save & Publish"

### Database Tables

All content stored in these MySQL tables:

**collections** - Collection configurations
```sql
handle | title | settings
pages  | Pages | {"route":"/{slug}","template":"page","layout":"layout"}
```

**entries** - Page content
```sql
id | slug | uri  | collection | blueprint | data (JSON)
1  | home | home | pages      | page      | {"title":"Homepage","content":"..."}
```

**blueprints** - Field definitions
```sql
namespace          | handle | data (JSON)
collections.pages  | page   | {"tabs":{"main":{"fields":[...]}}}
```

## Creating Additional Pages

### Example 1: About Page

**Via CP:**
1. Collections → Pages → Create Entry
2. Title: "About Us"
3. Slug: "about"
4. Content: "Learn more about Lie After Lie..."
5. Save

**Result**: Accessible at http://localhost:8000/about

### Example 2: Contact Page

**Via CP:**
1. Collections → Pages → Create Entry
2. Title: "Contact"
3. Slug: "contact"
4. Content: "Get in touch with us..."
5. Save

**Result**: Accessible at http://localhost:8000/contact

### Via Database (For Automation)

```sql
INSERT INTO entries (site, published, slug, uri, collection, blueprint, data, created_at, updated_at)
VALUES (
    'default',
    1,
    'about',
    'about',
    'pages',
    'page',
    '{"title":"About Us","content":"This is the about page content."}',
    NOW(),
    NOW()
);
```

## Adding Custom Fields to Blueprint

### Via CP (Easiest):
1. CP → Blueprints → collections.pages → page
2. Click "Edit Blueprint"
3. Add fields (SEO title, meta description, hero image, etc.)
4. Save

### Example: Adding SEO Fields

Fields you might want to add:
- `seo_title` (Text) - Custom page title for SEO
- `meta_description` (Textarea) - Meta description
- `og_image` (Assets) - Social media share image
- `show_in_nav` (Toggle) - Show in navigation menu

Then update your template to use these fields:

```blade
@extends('layout')

@section('head')
    <meta name="description" content="{{ $meta_description ?? '' }}">
    <meta property="og:title" content="{{ $seo_title ?? $title }}">
@endsection

@section('content')
    <!-- page content -->
@endsection
```

## Blade vs Antlers

### Why We Use Blade

**Blade Benefits:**
- Standard Laravel templating (familiar to Laravel developers)
- Full PHP integration
- Vite asset management (`@vite()` directive)
- Laravel components and includes
- Easier debugging with Laravel Debugbar

**Antlers (Statamic Default):**
- Statamic-specific templating language
- Designed for content editors
- More restrictive (security by design)
- Different syntax learning curve

### When to Use Each

**Use Blade when:**
- Building custom Laravel applications with Statamic content
- Need full Laravel ecosystem integration
- Developers familiar with Laravel/Blade
- Complex logic and integrations required

**Use Antlers when:**
- Pure content-focused sites
- Non-Laravel developers or content editors maintaining templates
- Want Statamic-native features out of the box
- Simpler content presentation needs

## Template Variables Available

In your Blade templates, these variables are automatically available:

```blade
{{ $title }}           # Entry title
{{ $content }}         # Entry content
{{ $slug }}            # Entry slug (from route)
```

To pass additional fields from the entry:

```php
// In routes/web.php
return view('templates.page', [
    'title' => $entry->get('title'),
    'content' => $entry->get('content'),
    'seo_title' => $entry->get('seo_title'),
    'meta_description' => $entry->get('meta_description'),
]);
```

Or pass the entire entry:

```php
return view('templates.page', [
    'entry' => $entry,
]);
```

Then access in template:

```blade
{{ $entry->title }}
{{ $entry->content }}
{{ $entry->get('custom_field') }}
```

## URLs and Routing

| Entry Slug | URL | Template |
|------------|-----|----------|
| `home` | `/home` | `templates/page.blade.php` |
| `about` | `/about` | `templates/page.blade.php` |
| `contact` | `/contact` | `templates/page.blade.php` |

All pages use the same template by default. To use different templates:

1. Create new template: `resources/views/templates/contact.blade.php`
2. In CP, set entry's template field to `contact`
3. Route automatically uses: `view('templates.contact')`

## Cache Management

After making changes to collections, blueprints, or entries via database:

```bash
docker exec lie-after-lie-app php artisan statamic:stache:clear
docker exec lie-after-lie-app php artisan cache:clear
```

**Note**: Changes via CP automatically clear caches - no manual clearing needed!

## Troubleshooting

### 404 Error on /home

**Check 1**: Entry exists
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT id, slug, collection FROM entries WHERE slug='home';
"
```

**Check 2**: Route is registered
```bash
docker exec lie-after-lie-app php artisan route:list | grep "/{slug}"
```

**Check 3**: Clear caches
```bash
docker exec lie-after-lie-app php artisan statamic:stache:clear
```

### Content Not Updating

**Issue**: Changes in CP don't show on frontend

**Solution 1**: Hard refresh browser (Ctrl+Shift+R / Cmd+Shift+R)

**Solution 2**: Clear Laravel cache
```bash
docker exec lie-after-lie-app php artisan cache:clear
docker exec lie-after-lie-app php artisan view:clear
```

**Solution 3**: Check entry published status
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT slug, published FROM entries WHERE slug='home';
"
```

### Template Not Found

**Error**: `View [templates.page] not found`

**Solution**: Verify file exists at correct path
```bash
ls -la /home/piotr/Desktop/PP/LieAfterLie/resources/views/templates/page.blade.php
```

**Create if missing**:
```bash
mkdir -p /home/piotr/Desktop/PP/LieAfterLie/resources/views/templates
# Then create page.blade.php
```

### Styles Not Loading

**Issue**: Page displays but without CSS

**Check 1**: Vite is running
```bash
docker compose ps node
```

**Check 2**: Check browser console for asset loading errors

**Solution**: Ensure layout includes Vite directive
```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

## Next Steps

1. **Add More Fields**: Extend page blueprint with SEO, images, custom fields
2. **Create More Pages**: Add About, Contact, Privacy pages
3. **Navigation Menu**: Create Statamic navigation in CP
4. **Custom Templates**: Create specialized templates for different page types
5. **Blog Collection**: Add another collection for blog posts
6. **Contact Form**: Use Statamic forms for contact functionality

## Key Takeaways

✅ **Database-Backed**: All content in MySQL, not files
✅ **Blade Templates**: Standard Laravel templates, not Antlers
✅ **Statamic CP**: Full CMS interface for content editing
✅ **Dynamic Routing**: One route handles all pages automatically
✅ **Fully Integrated**: Laravel + Statamic working together seamlessly

## Testing URLs

- **Homepage**: http://localhost:8000/home
- **Statamic CP**: http://localhost:8000/cp
- **Laravel Welcome**: http://localhost:8000/

## Related Files

- `routes/web.php` - Page routing logic
- `resources/views/layout.blade.php` - Main layout
- `resources/views/templates/page.blade.php` - Page template
- `config/statamic/eloquent-driver.php` - Database configuration
- Database tables: `collections`, `entries`, `blueprints`

---

**Status**: ✅ Fully operational
**Content Management**: Via Statamic CP
**Template Engine**: Blade (Laravel standard)
**Storage**: MySQL Database
