# Trade Fair Exhibitors Web Application

Laravel 11 web application for managing trade fair exhibitors.

## Requirements

- PHP 8.2+
- MySQL 5.7+
- Composer

## Quick Start

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Create database:**
   ```bash
   mysql -u root -e "CREATE DATABASE trade_fair;"
   ```

3. **Update `.env` with MySQL credentials:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=trade_fair
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate app key:**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations and seed data:**
   ```bash
   php artisan migrate --seed
   ```
   Or run separately:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Start server:**
   ```bash
   php artisan serve
   ```

7. **Access application:**
   Open `http://127.0.0.1:8000` in your browser

## Features

- Search exhibitors by name, country, or category
- Filter by country and category
- Create, update, and delete exhibitors
- RESTful API at `/api/exhibitors`
- Responsive Bootstrap 5.3 design

## API Endpoints

- `GET /api/exhibitors` - Get all exhibitors
- `GET /api/exhibitors?search=Apple` - Search exhibitors
- `GET /api/exhibitors?country=USA` - Filter by country
- `GET /api/exhibitors?category=Technology` - Filter by category
- `POST /api/exhibitors` - Create exhibitor
- `PUT /api/exhibitors/{id}` - Update exhibitor
- `DELETE /api/exhibitors/{id}` - Delete exhibitor
