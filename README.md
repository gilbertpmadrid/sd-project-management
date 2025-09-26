# Mini Laravel System — Project Management Tool

## Setup
- PHP 8.1+, Composer
- Install deps: `composer install`
- Copy env: `cp .env.example .env` (Windows: copy `.env.example` to `.env`)
- For quick local dev use SQLite:
  - Create `database/database.sqlite`
  - In `.env` set `DB_CONNECTION=sqlite` and `DB_DATABASE=database/database.sqlite`
- Install Breeze API: `composer require laravel/breeze --dev` then `php artisan breeze:install api`
- Migrate: `php artisan migrate`
- Seed demo users: `php artisan db:seed`
- Serve: `php artisan serve`

## Auth
- Sanctum token/session via Breeze API endpoints:
  - POST `/register`, POST `/login`, POST `/logout`
  - All project/task routes require `auth:sanctum`

## Roles
- Admin (`admin`) can manage all projects
- User (`user`) can manage only their own projects

## Entities
- Users hasMany Projects
- Projects hasMany Tasks
- Soft deletes enabled for Projects and Tasks

### Project
- Fields: `title`, `description`, `deadline`
- Progress: percentage of tasks with status `done`

### Task
- Fields: `title`, `status (todo|in_progress|done)`, `due_date`, `assignee_id`

## API
- Projects: `GET/POST /api/projects`, `GET/PUT/DELETE /api/projects/{id}`
- Tasks: `GET/POST /api/projects/{id}/tasks`, `GET/PUT/DELETE /api/tasks/{id}`
- JSON responses via API Resources. Validation via Form Requests.

## Activity Logs
- `activities` table stores `user_id`, `action`, `subject_type/id`, and optional `changes` for create/update/delete of projects/tasks.

## Deadline Reminders
- Notification `ProjectDeadlineReminder`
- Command `app:send-project-deadline-reminders` (scheduled daily at 09:00)

## Testing
- Feature tests cover:
  - Guest cannot access protected routes
  - Project creation
  - Task creation within own project
- Run: `php artisan test`

## Test Credentials
- Admin: `admin@example.com` / `password`
- User: `user@example.com` / `password`

## Notes
- Eager loading used for project listings (`tasks`), includes computed `progress`.
