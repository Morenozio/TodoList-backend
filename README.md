# Todo API – Backend Test (Talenavi)

## Tech Stack
- Laravel
- MySQL
- Maatwebsite Excel

## Features
- Create Todo (POST /api/todos)
- Export Todo to Excel with filtering (GET /api/todos/export)

## How to Run
1. Clone repository
2. Run `composer install`
3. Copy `.env.example` to `.env`
4. Configure database
5. Run `php artisan migrate`
6. Run `php artisan serve`

## API Example
- POST `/api/todos`
- GET `/api/todos/export`
