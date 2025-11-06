# Statamic CMS Access Guide

## Statamic Control Panel URL

**URL**: http://localhost:8000/cp

## Admin User Credentials

- **Email**: admin@admin.com
- **Password**: admin
- **Role**: Super Admin (full permissions)

## First Login

1. Open your browser and navigate to: http://localhost:8000/cp
2. Enter the credentials above
3. You will be logged into the Statamic Control Panel dashboard

## Key Information

### Control Panel Features

The Statamic CP provides:
- Content management interface
- Collection management (for your lie tracking)
- Asset management
- User management
- Form builder
- Navigation builder
- Taxonomy management
- Settings configuration

### Configuration

- **CP Route**: `/cp` (configured in `config/statamic/cp.php`)
- **User Repository**: Eloquent (database-backed users)
- **Authentication**: Laravel Sanctum
- **Database**: MySQL 8.0 on `lie_after_lie` database

### Database Tables

Statamic auth tables created:
- `users` - User accounts with Statamic columns (name, email, password, super, avatar, preferences, last_login)
- `role_user` - User role assignments
- `group_user` - User group assignments

### Users Table Structure

```
id                  - Auto increment primary key
name                - User's full name (required)
email               - Email address (unique, required)
email_verified_at   - Email verification timestamp
password            - Bcrypt hashed password
remember_token      - Session persistence token
created_at          - Account creation timestamp
updated_at          - Last update timestamp
super               - Super admin flag (1 = super admin, 0 = regular)
avatar              - Avatar URL or identifier
preferences         - JSON field for user preferences
last_login          - Last login timestamp
```

## Creating Additional Users

### Via Artisan Command (requires name parameter)

```bash
docker exec lie-after-lie-app php artisan statamic:make:user user@example.com --super --password=password
```

Note: This command will fail if you don't provide a name interactively. It's better to use the CP interface or direct SQL.

### Via Statamic Control Panel (Recommended)

1. Log into CP: http://localhost:8000/cp
2. Navigate to Users section
3. Click "Create User"
4. Fill in name, email, password
5. Assign roles/permissions as needed

### Via Direct SQL (For Automation)

```bash
# Generate password hash
PASSWORD_HASH=$(docker exec lie-after-lie-app php -r "echo password_hash('yourpassword', PASSWORD_BCRYPT);")

# Insert user
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
INSERT INTO users (name, email, password, super, created_at, updated_at)
VALUES ('User Name', 'user@example.com', '$PASSWORD_HASH', 0, NOW(), NOW());
"
```

## Statamic Configuration Files

Located in `config/statamic/`:
- `cp.php` - Control Panel configuration
- `users.php` - User repository and authentication settings
- `api.php` - API configuration
- `assets.php` - Asset management settings
- `collections.php` - Collection configuration

## Next Steps for Your Project

1. **Access the CP**: Log in to familiarize yourself with the interface
2. **Create Collections**: Set up collections for your lie tracking content
3. **Configure Blueprints**: Define fields for your lie entries
4. **Set Up Navigation**: Create navigation structures for your app
5. **Asset Management**: Upload and manage any images or files

## Troubleshooting

### Can't Access CP

**Issue**: Getting 404 on `/cp`
**Solution**: Ensure CP is enabled in `.env`:
```
CP_ENABLED=true
CP_ROUTE=cp
```

**Issue**: Redirect loop or blank page
**Solution**: Clear cache:
```bash
docker exec lie-after-lie-app php artisan cache:clear
docker exec lie-after-lie-app php artisan config:clear
```

### Login Issues

**Issue**: "Invalid credentials"
**Solution**: Verify user exists:
```bash
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
SELECT id, name, email, super FROM users WHERE email='admin@admin.com';
"
```

**Issue**: User exists but can't log in
**Solution**: Reset password:
```bash
# Generate new password hash
NEW_HASH=$(docker exec lie-after-lie-app php -r "echo password_hash('newpassword', PASSWORD_BCRYPT);")

# Update password
docker exec lie-after-lie-db mysql -u lie_user -plie_password lie_after_lie -e "
UPDATE users SET password='$NEW_HASH' WHERE email='admin@admin.com';
"
```

### Database Issues

**Issue**: "Table 'users' doesn't have column 'super'"
**Solution**: Run Statamic auth migration:
```bash
docker exec lie-after-lie-app php artisan statamic:auth:migration
docker exec lie-after-lie-app php artisan migrate --force
```

## Statamic Documentation

- Official Docs: https://statamic.dev/
- Control Panel Guide: https://statamic.dev/control-panel
- Users & Permissions: https://statamic.dev/users
- Collections: https://statamic.dev/collections

## Security Notes

**Important**: The default admin password is insecure. Change it immediately after first login:

1. Log into CP
2. Click your avatar (top right)
3. Select "Profile"
4. Click "Change Password"
5. Set a strong password

For production deployment, ensure:
- Change all default passwords
- Enable email verification
- Configure proper authentication guards
- Set up role-based permissions
- Enable HTTPS
- Review Statamic security best practices

---

**Status**: Statamic CP is fully configured and accessible
**Admin Account**: Created and verified
**Ready**: Begin content management and CMS configuration
