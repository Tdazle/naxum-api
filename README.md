# Contact Form API

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](https://opensource.org/licenses/MIT)

A robust, scalable RESTful API for handling contact form submissions built with Laravel 12. This API follows best practices including Repository Pattern, Service Layer architecture, and comprehensive request validation.

## ✨ Features

- **RESTful API Endpoints** for contact form submission and management
- **Repository Pattern** for clean data access
- **Service Layer** for business logic separation
- **Request Validation** with custom error messages
- **PSR-12** coding standards
- **API Documentation** with OpenAPI/Swagger (coming soon)
- **Rate Limiting** for abuse prevention
- **Comprehensive Logging** for debugging and monitoring
- **Soft Deletes** for data retention

## 📁 Project Structure

```
naxum-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── ContactController.php  # Handles API requests for contacts
│   │   └── Requests/
│   │       └── StoreContactRequest.php    # Form request validation
│   ├── Models/
│   │   └── Contact.php                    # Contact model with relationships
│   ├── Providers/
│   │   └── AppServiceProvider.php         # Service container bindings
│   ├── Repositories/
│   │   ├── Eloquent/
│   │   │   └── ContactRepository.php      # Eloquent implementation of repository
│   │   └── Interfaces/
│   │       └── ContactRepositoryInterface.php  # Repository interface
│   └── Services/
│       └── ContactService.php             # Business logic for contacts
├── bootstrap/
│   ├── app.php                           # Application configuration
│   └── providers.php                     # Service providers
├── config/                               # Configuration files
├── database/
│   ├── migrations/
│   │   └── [timestamp]_create_contacts_table.php  # Database schema
│   └── seeders/                          # Database seeders
├── public/                               # Publicly accessible files
├── resources/
│   ├── js/                               # JavaScript files
│   ├── css/                              # CSS files
│   └── views/                            # Blade templates
├── routes/
│   ├── api.php                           # API routes
│   ├── console.php                       # Console commands
│   └── web.php                           # Web routes
├── storage/                              # Storage for logs, cache, etc.
├── tests/                                # Test files
├── .env.example                          # Environment variables example
├── .gitignore                            # Git ignore file
├── composer.json                         # PHP dependencies
├── package.json                          # Node.js dependencies
└── README.md                             # This file
```

## 🚀 Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 8.0+ or MariaDB 10.3+
- Node.js & NPM (for frontend assets if needed)

### Installation

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Install NPM dependencies** (if needed)
   ```bash
   npm install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Update your `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=naxum_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🛠️ API Endpoints

### Submit Contact Form

```http
POST /api/v1/contact
```

**Request Body**
```json
{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john.doe@example.com",
    "phone_number": "+1234567890",
}
```

**Success Response (201 Created)**
```json
{
    "success": true,
    "message": "Contact form submitted successfully",
    "data": {
        "first_name": "John",
        "last_name": "Doe",
        "email": "john.doe@example.com",
        "phone_number": "+1234567890",
        "contacted_at": "2025-09-28T04:00:00.000000Z",
        "updated_at": "2025-09-28T04:00:00.000000Z",
        "created_at": "2025-09-28T04:00:00.000000Z",
        "id": 1
    }
}
```

### Get All Contacts

```http
GET /api/v1/contacts
```

**Success Response (200 OK)**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "first_name": "John",
            "last_name": "Doe",
            "email": "john.doe@example.com",
            "phone_number": "+1234567890",
            "contacted_at": "2025-09-28T04:00:00.000000Z",
            "created_at": "2025-09-28T04:00:00.000000Z",
            "updated_at": "2025-09-28T04:00:00.000000Z",
            "deleted_at": null
        }
    ]
}
```

## 🧪 Testing

Run the test suite with:

```bash
 php artisan test
```

## 📝 License

This project is open-source and available under the [MIT License](LICENSE).

## 🤝 Contributing

Contributions are welcome! Please read our [contributing guidelines](CONTRIBUTING.md) before submitting pull requests.

## 📧 Contact

For any inquiries, please open an issue or contact the maintainers.

## 📚 Documentation

For more detailed documentation, please visit our [Wiki](https://github.com/yourusername/contact-form-api/wiki).

---

Built with ❤️ using Laravel

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
