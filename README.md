# Inventory Management Web App

A Laravel-based web application for managing inventory, customers, orders, employees, and service teams. This application provides a comprehensive solution for tracking products, processing orders, managing customer relationships, and coordinating service teams.

## Features

- **Product Management**: Add, update, and track inventory items with pricing and stock levels.
- **Customer Management**: Maintain customer information and order history.
- **Order Processing**: Create and manage orders with multiple items.
- **Employee Management**: Handle employee records and assignments.
- **Service Teams**: Organize teams and assign members for service operations.
- **History Tracking**: Log changes and activities within the system.
- **API Support**: RESTful API endpoints for integration.

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/inventory-management-web-app.git
   cd inventory-management-web-app
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node.js dependencies:
   ```bash
   npm install
   ```

4. Copy the environment file and configure:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Run database migrations:
   ```bash
   php artisan migrate
   ```

6. For local demos, optionally seed the database. `test@example.com` and `admin@example.com` each get a separate sample inventory. New accounts start empty.
   ```bash
   php artisan db:seed
   ```

7. Build assets:
   ```bash
   npm run build
   ```

8. Start the development server:
   ```bash
   php artisan serve
   ```

## Usage

Inventory belongs to the signed-in account. When upgrading a shared database, the migration leaves existing rows without an owner. Assign verified records and their related rows to the appropriate user before seeding. Unassigned rows stay hidden from signed-in accounts.

Start MySQL before starting Laravel. If you run Vue separately, use `php artisan serve` in this repository. Open `/login` on the Vue server (usually `http://127.0.0.1:5173/login`) to access the inventory dashboard. Vue expects the API at `http://127.0.0.1:8000/api/v1`.

To register, enter your name, a unique email and a password of at least eight characters. Enter the same password in the confirmation field. The example login in [the frontend guide](FRONTEND_GUIDE.md) requires the optional demo seed. Use those public credentials only for local development.

`composer run dev` starts Laravel, the queue worker and Laravel's Vite server. For live logs, run `php artisan pail --timeout=0` separately on systems with PCNTL, or use `Get-Content storage/logs/laravel.log -Wait -Tail 20` in PowerShell.

## Testing

The test suite uses in-memory SQLite and requires the PHP `pdo_sqlite` extension.

```bash
php artisan test
```

## Contributing

Contributions are welcome! Please follow the standard Laravel contribution guidelines.

## License

This project is licensed under the MIT License.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
