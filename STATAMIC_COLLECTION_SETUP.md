# Statamic Pages Collection Setup

## Overview

Successfully created a database-backed "Pages" collection in Statamic with a homepage entry accessible at `/home`.

## What Was Created

### 1. Eloquent Driver Configuration

**Location**: `config/statamic/eloquent-driver.php`

Changed the following repositories from `file` to `eloquent` driver:
- `blueprints` - Blueprint definitions stored in database
- `collections` - Collection configurations stored in database
- `collection_trees` - Collection tree structures stored in database
- `entries` - Entry content stored in database

### 2. Database Tables

Created the following Statamic tables:
- `collections` - Collection configurations
- `entries` - All entry content
- `blueprints` - Blueprint definitions
- `taxonomies` - Taxonomy definitions
- `terms` - Term entries
- `globals` - Global sets
- `global_variables` - Global variables
- `navigations` - Navigation menus
- `navigation_trees` - Navigation tree structures
- `forms` - Form definitions
- `form_submissions` - Form submissions
- `asset_containers` - Asset container configs
- `assets` - Asset metadata
- `revisions` - Content revisions
- `tokens` - API tokens
- `fieldsets` - Fieldset definitions
- `sites` - Multi-site configurations

### 3. Pages Collection

**Database Entry**:
```sql
Handle: pages
Title: Pages
Settings: {"template":"page","layout":"layout","route":"/{slug}"}
```

**Configuration**:
- Template: `page` (renders using `resources/views/templates/page.blade.php`)
- Layout: `layout` (uses `resources/views/layout.blade.php`)
- Route: `/{slug}` (entries accessible at their slug URL)

### 4. Page Blueprint

**Database Entry**:
```sql
Namespace: collections.pages
Handle: page
```

**Fields**:
- `title` (Text) - Required, displays as "Title"
- `content` (Textarea) - Required, displays as "Content"

### 5. Homepage Entry

**Database Entry**:
```sql
ID: 1
Site: default
Slug: home
URI: home
Collection: pages
Blueprint: page
Published: true
```

**Content**:
```json
{
  "title": "Homepage",
  "content": "Welcome to the Lie After Lie homepage. This is a sample content that can be edited through the Statamic Control Panel."
}
```

### 6. Web Route

**Location**: `routes/web.php`

```php
Route::get('/home', function () {
    $entry = Entry::query()
        ->where('collection', 'pages')
        ->where('slug', 'home')
        ->first();

    if (!$entry) {
        abort(404);
    }

    return view('templates.page', [
        'title' => $entry->get('title'),
        'content' => $entry->get('content'),
    ]);
});
```

### 7. Blade Templates

**Layout Template**: `resources/views/layout.blade.php`
- Main application layout with header
- Vite asset loading
- Content section

**Page Template**: `resources/views/templates/page.blade.php`
- Extends layout
- Displays title and content
- Styled with Tailwind CSS

## Accessing the Homepage

**URL**: http://localhost:8000/home

**Expected Output**:
- Title: "Homepage"
- Content: "Welcome to the Lie After Lie homepage. This is a sample content that can be edited through the Statamic Control Panel."
- Styled with Tailwind CSS (white background, shadow, padding)

## Editing Content via Statamic CP

1. **Log into Control Panel**: http://localhost:8000/cp
   - Email: admin@admin.com
   - Password: admin

2. **Navigate to Collections**:
   - Go to "Collections" in the sidebar
   - Click on "Pages"

3. **Edit Homepage Entry**:
   - Click on "Homepage" entry
   - Edit the "Title" and "Content" fields
   - Click "Save"

4. **View Changes**:
   - Visit http://localhost:8000/home to see updated content
   - Changes are stored in the database immediately

## Database Schema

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
    date VARCHAR(255),
    order INT,
    collection VARCHAR(255) NOT NULL,
    blueprint VARCHAR(30),
    data JSON NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Blueprints Table
```sql
CREATE TABLE blueprints (
    namespace VARCHAR(255),
    handle VARCHAR(255),
    data JSON NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    PRIMARY KEY (namespace, handle)
);
```

## Creating Additional Pages

### Via Statamic CP (Recommended)

1. Log into CP: http://localhost:8000/cp
2. Go to Collections → Pages
3. Click "Create Entry"
4. Fill in Title and Content
5. Set Slug (this becomes the URL: /{slug})
6. Click "Save & Publish"

### Via Database (For Automation)

```sql
-- Generate new entry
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

### Via Laravel/PHP

```php
use Statamic\Facades\Entry;

$entry = Entry::make()
    ->collection('pages')
    ->blueprint('page')
    ->slug('about')
    ->data([
        'title' => 'About Us',
        'content' => 'This is the about page content.',
    ])
    ->published(true);

$entry->save();
```

## Route Configuration Options

### Option 1: Individual Routes (Current)
```php
Route::get('/home', function () {
    // ... fetch and display entry
});
```

### Option 2: Dynamic Route (Handles All Pages)
```php
Route::get('/{slug}', function ($slug) {
    $entry = Entry::query()
        ->where('collection', 'pages')
        ->where('slug', $slug)
        ->first();

    if (!$entry) {
        abort(404);
    }

    return view('templates.page', [
        'title' => $entry->get('title'),
        'content' => $entry->get('content'),
    ]);
});
```

### Option 3: Statamic Native Routes (Automatic)
The collection configuration already includes `"route":"/{slug}"`, so Statamic should automatically create routes for all entries. However, we created a manual route to ensure `/home` works specifically.

## Verifying Database Storage

### Check Collection
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT handle, title FROM collections WHERE handle='pages';
"
```

### Check Blueprint
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT namespace, handle FROM blueprints WHERE namespace='collections.pages';
"
```

### Check Entry
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT id, slug, collection, blueprint, data FROM entries WHERE slug='home';
"
```

## Troubleshooting

### Entry Not Displaying

**Issue**: 404 error when accessing /home
**Solution**: Clear caches:
```bash
docker exec lie-after-lie-app php artisan statamic:stache:clear
docker exec lie-after-lie-app php artisan cache:clear
docker exec lie-after-lie-app php artisan config:clear
```

### Can't See Collection in CP

**Issue**: Pages collection not visible in Control Panel
**Solution**:
1. Clear Statamic cache: `php artisan statamic:stache:clear`
2. Check database: `SELECT * FROM collections WHERE handle='pages';`
3. Verify eloquent-driver config: `collections.driver = 'eloquent'`

### Content Not Updating

**Issue**: Changes in CP don't reflect on frontend
**Solution**:
1. Clear caches (see above)
2. Check entry data in database
3. Verify route is fetching from database, not cache

### Blueprint Not Working

**Issue**: Fields not appearing in CP
**Solution**:
1. Verify blueprint exists: `SELECT * FROM blueprints WHERE namespace='collections.pages';`
2. Check JSON structure in `data` column
3. Clear blueprint cache: `php artisan statamic:stache:clear`

## File Locations

```
/home/piotr/Desktop/PP/LieAfterLie/
├── config/
│   └── statamic/
│       └── eloquent-driver.php (Eloquent configuration)
├── database/
│   └── migrations/
│       ├── 2024_03_07_100000_create_collections_table.php
│       ├── 2024_03_07_100000_create_entries_table.php
│       └── 2024_03_07_100000_create_blueprints_table.php
├── resources/
│   └── views/
│       ├── layout.blade.php (Main layout)
│       └── templates/
│           └── page.blade.php (Page template)
├── routes/
│   └── web.php (Web routes including /home)
└── content/
    └── collections/
        └── pages.yaml (Optional file-based config, overridden by DB)
```

## Benefits of Database Storage

1. **Performance**: Faster queries compared to file parsing
2. **Scalability**: Better for large numbers of entries
3. **Searchability**: Direct SQL queries for complex filtering
4. **Atomic Updates**: Database transactions ensure data integrity
5. **Concurrent Editing**: Better handling of multiple editors
6. **Backup/Restore**: Standard database backup procedures
7. **Integration**: Easier integration with other database-backed systems

## Migration from File-Based to Eloquent

If you had existing file-based content, you can import it:

```bash
# Import collections from files to database
docker exec lie-after-lie-app php artisan statamic:eloquent:import

# Or specific repositories
docker exec lie-after-lie-app php artisan statamic:eloquent:import --only=entries
docker exec lie-after-lie-app php artisan statamic:eloquent:import --only=collections
```

## Next Steps

1. **Add More Fields**: Extend the page blueprint with SEO fields, images, etc.
2. **Create More Pages**: Add About, Contact, Privacy pages via CP
3. **Dynamic Routes**: Implement catch-all route for automatic page rendering
4. **Navigation**: Create navigation menu in Statamic
5. **Taxonomies**: Add categories or tags for content organization
6. **Forms**: Create contact forms using Statamic's form builder
7. **Assets**: Configure asset containers for image uploads

## Related Documentation

- **Statamic Eloquent Driver**: https://github.com/statamic/eloquent-driver
- **Statamic Collections**: https://statamic.dev/collections
- **Statamic Blueprints**: https://statamic.dev/blueprints
- **Statamic Entries**: https://statamic.dev/entries
- **Laravel Routing**: https://laravel.com/docs/12.x/routing

---

**Status**: Collection configured, homepage entry created, accessible at /home
**Storage**: All data stored in MySQL database
**Editable**: Content can be managed via Statamic Control Panel
