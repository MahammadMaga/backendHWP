# Back-End Task Manager

A responsive PHP and MySQL task-management application that supports creating, editing, filtering, sorting, and deleting tasks.

## Features

- CRUD operations for tasks
- Task categories and tags using many-to-many relationships
- Priority, status, difficulty, and category lookup tables
- Direct status updates from the dashboard
- Search by task name
- Filters for status, priority, and difficulty
- Sorting by ID, name, start date, or deadline
- Task statistics and completion rate
- Chart.js status and priority charts
- PDO prepared statements and transactions
- Server-side validation and CSRF protection
- PHP session flash messages
- Responsive HTML and CSS interface

## Technologies

- PHP 8.3+
- MySQL / MariaDB
- PDO
- HTML5 and CSS3
- JavaScript
- Chart.js

## Project Structure

```text
HWP/
├── actions/          # Create, update, status, and delete handlers
├── classes/          # Task and lookup entity classes
├── config/           # PDO database configuration
├── css/              # Stylesheets
├── includes/         # Shared session and CSRF helpers
├── js/               # JavaScript assets
├── sql/              # Exported database schema and data
├── tests/            # Database and class tests
├── .htaccess         # Basic web-server protection
├── dashboard.php     # Dashboard, filters, statistics, and charts
├── edit_task.php     # Task editing form
└── index.php         # Task creation form
```

## Database Setup

1. Create a MySQL or MariaDB database.
2. Import `sql/javadzademahammad_hwp.sql` using phpMyAdmin or the MySQL CLI.
3. Ensure the database user has permissions to select, insert, update, and delete records.

The main SQL entities are:

- `USERS`
- `TASKS`
- `CATEGORIES`
- `PRIORITIES`
- `STATUSES`
- `DIFFICULTIES`
- `TAGS`
- `TO_CONTAIN`: tasks to categories
- `TO_ASSOCIATE`: tasks to tags

Both `TO_CONTAIN` and `TO_ASSOCIATE` implement many-to-many relationships.

## Environment Configuration

Create a `.env` file in the project directory:

```env
DB_HOST=your_database_host
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASSWORD=your_database_password
```

Do not upload `.env` to a public repository or web-accessible source archive. It is excluded by `.gitignore`.

## Local Usage

From the project directory, start PHP's development server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000/index.php
```

Use `dashboard.php` to view, filter, sort, update, and delete tasks.

## Security and Data Handling

- Database access uses PDO and prepared statements.
- State-changing POST actions verify a session CSRF token.
- User-visible values are escaped with `htmlspecialchars()`.
- Database writes involving tasks and relationships use transactions.
- Invalid dates and required fields are validated on the server.
- Session cookies use HttpOnly and SameSite protection.

## Testing

Run PHP syntax validation from the project directory:

```bash
find . -type f -name '*.php' -print0 | sort -z | xargs -0 -n1 php -l
```

A database connectivity test is also available:

```bash
php tests/test_connection.php
```

Remove or restrict the `tests/` directory on a public server.

## Deployment Notes

1. Upload the project files to the Alwaysdata web directory.
2. Configure `.env` using the Alwaysdata database host, database name, username, and password.
3. Import the SQL dump into the Alwaysdata database.
4. Enable PHP 8 or a newer supported PHP version.
5. Verify HTTPS and confirm that `.env` cannot be downloaded publicly.
6. Test task creation, editing, status updates, filtering, and deletion after deployment.
