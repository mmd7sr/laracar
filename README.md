Car Management System (Laravel)
A simple admin panel built with Laravel for managing car brands, models, and vehicles.

This project demonstrates a clean backend structure with CRUD operations, relational database design, filtering, search, and pagination.

Features
Manage Brands
Manage Models
Manage Cars
Relational database structure
Brand → Model → Car
Search functionality
Filtering by brand, model, and status
Pagination
Bootstrap-based admin interface
Clean MVC architecture
Tech Stack
PHP
Laravel
MySQL
Blade
Bootstrap
Eloquent ORM
Database Structure
Brand

→ has many Models

Model

→ belongs to Brand

→ has many Cars

Car

→ belongs to Model

Installation
Clone the repository
text
git clone https://github.com/your-username/car-management-system.git
Enter project directory
text
cd car-management-system
Install dependencies
text
composer install
Create environment file
text
cp .env.example .env
Generate application key
text
php artisan key:generate
Configure database in .env
text
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
Run migrations
text
php artisan migrate
Start development server
text
php artisan serve
Open:

text
http://127.0.0.1:8000
Screenshots
Admin Panel includes:

Brand management
Model management
Car management
Search and filters
Pagination
(You can add screenshots here later)

Author
Mohammad Hossein Rahimpour

Laravel Backend Developer