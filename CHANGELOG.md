# Changelog

All notable changes to Laravel Starter will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Performance — Blaze migration final results (Phase 4, 2026-11-30)

Benchmark: `php artisan benchmark:render --iterations=2000`
View: `benchmark/component-heavy` — 30 Cube anonymous-component renders per pass
(x-cube::label, x-cube::input, x-cube::button, x-cube::badge, x-cube::alert, x-cube::card × 5 blocks)
Environment: PHP 8.4 CLI, Laravel 13, Herd local (Windows 11)

| Phase                       | Total (2 000 passes) | Per-render | vs Blaze-OFF baseline |
|-----------------------------|----------------------|------------|------------------------|
| Phase 0 — Blaze OFF         | 31 785.94 ms         | 15.893 ms  | baseline               |
| Phase 1 — Blaze ON (compile)| 2 745.39 ms          | 1.373 ms   | **11.6× faster (91.4% overhead removed)** |
| Phase 4 — compile + fold    | 1 911.00 ms          | 0.956 ms   | **16.6× faster (94.0% overhead removed)** |

Phase 2 extracted raw HTML into anonymous Blade components (auth/*, frontend/*); Phase 3 applied
`@blaze(fold: true)` to 3 static-leaf components (auth/divider, auth/page-title, frontend/section-divider).

### Changed
- Moved `spatie/laravel-activitylog` dependency to `nasirkhan/module-manager` — the package is now installed transitively; remove it from your own `composer.json` if listed directly
- Moved `intervention/image-laravel` dependency to `nasirkhan/module-manager` — required by `nasirkhan/laravel-jodit` for image resize/crop operations in the file browser; remove it from your own `composer.json` if listed directly

## [13.0.0] - 2026-02-26

### Added
- Health check command (`starter:health-check`) with feature tests
- Update command (`starter:update`) with feature tests
- `UsersIndex` Livewire component with live search and pagination reset
- Resend email confirmation functionality
- Unlink social provider functionality from user profile
- User profile management with linked/unlinked provider display
- `laravel-cube` package integration (`nasirkhan/laravel-cube`) for shared frontend components
- Module testsuite registered in `phpunit.xml`
- `user_providers` table indexes via new migration

### Changed
- Frontend components migrated to `cube` namespace (header, footer, nav-item, button, dynamic menu)
- Settings functionality migrated to `module-manager` package
- Refactored `getTableColumns` and `getStatusLabelAttribute` to use `match` expressions
- Improved code readability and maintainability across multiple refactors
- Removed deprecated standalone Blade component files superseded by cube package
- Updated package versions in `composer.json`

### Fixed
- Accessibility: added `aria-labelledby` attributes to form elements and buttons in user/role management views
- Removed deprecated error handling from messages layout
- Streamlined head section in main layout

### Removed
- Outdated documentation files
- Deprecated frontend components replaced by `cube` namespace equivalents

## [12.20.0] - 2026-02-10

### Added
- Updateability strategy implementation following Laravel's native override pattern
- Module publishing system for selective customization
- Livewire v4 component standardization
- Comprehensive CHANGELOG.md for version tracking
- UPGRADE.md guide for version migrations
- CONTRIBUTING.md for contributor guidelines
- `starter:install` command for streamlined setup
- Local package development support via composer path repository
- Module management commands (publish, status, diff)

### Changed
- Enhanced module-manager package with publishing capabilities
- Improved documentation structure

### Fixed
- Docker compose PHP version (8.1 → 8.3)

### Features
- **Authentication & Authorization**
  - Laravel Breeze integration
  - Role and permission management
  - Social login (Google, Facebook, GitHub)
  - Email verification
  - Password reset functionality
  
- **User Management**
  - User CRUD operations
  - Profile management
  - Avatar upload
  - User roles and permissions
  - Activity tracking

- **Module System**
  - Post module with CRUD operations
  - Category module
  - Tag module  
  - Menu module with dynamic menu builder
  - Module generator command

- **Admin Panel**
  - Modern dashboard
  - User management interface
  - Role and permission management
  - Activity log viewer
  - Media library
  - Backup management
  - Settings management

- **Frontend**
  - Responsive design
  - Dark mode toggle
  - User profiles
  - Recent posts display
  - Multi-language support

### Technical
- PSR-12 coding standards (Laravel Pint)
- PHPUnit test framework
- GitHub Actions CI/CD pipeline
- Docker support via Laravel Sail
- Modular architecture for scalability
- Queue system ready
- Cache configuration
- Session management
- Mail configuration

### Developer Experience
- Artisan commands for common tasks
- Helper functions for common operations
- Comprehensive seeding system
- Factory classes for testing
- Clear directory structure
- Modular code organization

## [2.x] - 2024

Previous versions (before comprehensive changelog implementation)

[Unreleased]: https://github.com/nasirkhan/laravel-starter/compare/v13.0.0...HEAD
[13.0.0]: https://github.com/nasirkhan/laravel-starter/compare/v12.20.0...v13.0.0
[12.20.0]: https://github.com/nasirkhan/laravel-starter/releases/tag/v12.20.0
