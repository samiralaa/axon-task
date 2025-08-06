# Axon-eg Task

This Laravel application validates and filters international phone numbers based on specific patterns per country. The system supports seeding fake phone data, applying regular expression validation, and unit testing the validation logic.

## Features

- Country-specific phone number validation
- Support for countries like Cameroon, Ethiopia, Morocco, Mozambique, and Uganda
- Seed database with fake phone numbers
- Status marking: `valid` or `invalid`
- Artisan command to process validation
- PHPUnit test coverage

---

## Technologies Used

- Laravel 10+
- MySQL or SQLite (for testing)
- PHPUnit
- Faker

---

## Setup Instructions

1. **Clone the repository**

   ```bash
   git clone https://github.com/samiralaa/axon-task
   cd axon-task
   
## Installation

Follow these steps to set up the project locally:


## Requirements

- PHP >= 8.2
- Laravel >= 11
- Composer
- MySQL or any other supported database



   2. **Install dependencies:**
   ```bash
   composer install
   ```
   3. **Copy the example environment file and make the required configuration changes:**
   ```bash
   cp .env.example .env
   ```
   4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```
   5. **Create a new database and update the database configuration in the `.env` file:**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   ```
   6. **Run the database migrations:**
   ```bash
   php artisan migrate
   ```
   ```bash
   php artisan db:seed
   7. **Start the local development server:**
   ```bash
   php artisan serve
   ```
   8. **Open the application in your browser:**
   ```
   http://localhost:8000/
   ```
   
