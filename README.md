# My Laravel Project

An e-commerce web application built with Laravel. It includes an admin panel for managing products and inventory.

## Features

- Admin panel
- Product management (create, view, edit, delete)
- Inventory management
- Responsive Blade views

## Tech Stack

- **Backend:** Laravel, PHP
- **Database:** MySQL
- **Frontend:** Blade, CSS, JavaScript
- **Build Tool:** Vite

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL

## Installation

1. Clone the repository

   ```bash
   git clone https://github.com/zuneraangel/my_laravel_project.git
   cd my_laravel_project
   ```

2. Install PHP dependencies

   ```bash
   composer install
   ```

3. Create the environment file

   ```bash
   copy .env.example .env
   ```

   (On Mac/Linux use `cp .env.example .env`)

4. Generate the application key

   ```bash
   php artisan key:generate
   ```

5. Configure your database in the `.env` file

   ```
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. Run the migrations

   ```bash
   php artisan migrate
   ```

7. Install frontend dependencies and build assets

   ```bash
   npm install
   npm run dev
   ```

8. Start the development server

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000` in your browser.

## Screenshots

_Add screenshots of your admin panel and product pages here._

## Author

**zuneraangel**
GitHub: [@zuneraangel](https://github.com/zuneraangel)

## License

This project is open source and available under the [MIT License](LICENSE).
