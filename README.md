# Laravel 12 Tasks App (Clean Architecture)

## Requirements
- PHP >= 8.3
- Composer
- MySQL
- Node & npm (for frontend assets, optional)
- Laravel 12

## Setup
1. Clone / create Laravel 12 project.
2. Ensure `composer.json` requires `"laravel/framework": "^12.0"` and PHP >= 8.3.
3. Copy files into project as shown in structure.
4. Run:
   ```bash
   composer install
   cp .env.example .env
   # set DB_CONNECTION, DB_DATABASE, DB_USERNAME, DB_PASSWORD
   php artisan key:generate
   php artisan migrate
