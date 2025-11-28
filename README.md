# Task Management API (Laravel)

A simple and clean Task Management API built using Laravel.  
Includes CRUD operations, status transitions, validations, and pagination.

### Task CRUD
- Create Task  
- Update Task  
- Delete Task  
- Show Single Task  
- List Tasks (Paginated)

Allowed:
- `todo` → `in_progress`
- `in_progress` → `done`

Not Allowed:
- Any change after status is `done`
- `todo` → `done` (must go through `in_progress`)

- High priority tasks must be due within 7 days
- Prevent invalid status transitions
- Proper API error responses

## Tech Stack

- PHP version :- 8.2
- Laravel version :- 12
- MySQL
- Bootstrap (UI)
- jQuery + DataTables (Frontend)


## Follow these steps to run this project locally:
- composer install
- cp .env.example .env
- php artisan key:generate
- php artisan migrate
- php artisan db:seed

