# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Essential Commands

### Development
```bash
# Start the development server (runs both PHP and Vite)
php artisan serve
npm run dev

# Build frontend assets for production
npm run build

# Run TypeScript type checking before build
vue-tsc
```

### Testing
```bash
# Run all tests using Pest PHP
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run tests in watch mode
php artisan test --watch

# Run a specific test file
php artisan test tests/Feature/ExampleTest.php

# Create new test files
php artisan pest:test Feature/MyFeatureTest
php artisan pest:test Unit/MyUnitTest
```

### Code Quality
```bash
# Format PHP code using Laravel Pint
./vendor/bin/pint

# Run Pint with specific configuration
./vendor/bin/pint --config pint.json

# Check TypeScript types
vue-tsc --noEmit
```

### Database
```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Refresh database with seeders
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_example_table
```

### Queue Management
```bash
# Start Horizon for queue processing
php artisan horizon

# Monitor Horizon status
php artisan horizon:status

# Clear failed jobs
php artisan queue:flush
```

## Architecture Overview

This is a monolithic Laravel 12 + Vue 3 application using Inertia.js for seamless SPA experience.

### Backend Architecture
- **Laravel Actions Pattern**: Business logic is organized in `app/Actions/` using the `lorisleiva/laravel-actions` package
- **Resource Controllers**: HTTP controllers follow RESTful conventions in `app/Http/Controllers/`
- **API Resources**: JSON responses are structured using Laravel Resources in `app/Http/Resources/`
- **Form Requests**: Validation logic lives in `app/Http/Requests/`
- **Policies**: Authorization is handled via policies in `app/Policies/`
- **Services**: External integrations (OneDrive, DeepL, ERP) are in `app/Services/`
- **Jobs**: Background processing uses Laravel Jobs in `app/Jobs/`

### Frontend Architecture
- **Inertia Pages**: Vue components in `resources/js/Pages/` map to routes
- **Shared Components**: Reusable Vue components in `resources/js/Components/`
- **Composables**: Vue 3 composition API utilities in `resources/js/Composables/`
- **Type Definitions**: TypeScript types in `resources/js/types/`
- **Naive UI**: Primary component library for consistent UI
- **Tailwind CSS**: Utility-first CSS framework for styling

### Key Integrations
1. **Microsoft OneDrive**: File synchronization via Microsoft Graph API (`app/Services/OneDriveService.php`)
2. **External ERP System**: Custom integration for order/product sync
3. **DeepL API**: Multi-language translation support
4. **Pusher**: Real-time WebSocket connections for live updates
5. **AWS S3**: File storage via Flysystem adapter

### Database Structure
- Uses MySQL with complex relationships including polymorphic relations
- Key models include: User, Organization, Folder, File, Product, Order, Board, StickyNote
- Implements soft deletes for most models
- Uses Laravel Scout for full-text search capabilities

### Authentication & Authorization
- Laravel Sanctum for API authentication
- Spatie Laravel Permission for role-based access control
- Custom policies for fine-grained authorization
- Support for external user access via tokens

### File Management System
- Hierarchical folder structure with parent-child relationships
- File chunking for large uploads
- Thumbnail generation for images
- Share functionality with internal/external users
- Activity logging for all file operations

### Testing Approach
- Pest PHP is the testing framework
- Tests are organized in `tests/Feature/` and `tests/Unit/`
- Database transactions ensure test isolation
- Factories and seeders for test data generation

### Important Patterns
1. **Action Classes**: Business logic should be encapsulated in action classes
2. **Form Requests**: Always validate input using Form Request classes
3. **Resources**: Use API Resources for consistent JSON responses
4. **Composables**: Share Vue logic using composables pattern
5. **Type Safety**: Leverage TypeScript for frontend type safety