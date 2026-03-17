HR System API
Tornet Company Assignment Version-1
A Laravel-based HR Management System REST API built for torNET Company.

Requirements

- PHP 8.2+
- Composer
- MySQL
- Laravel 11

Installation

1. Clone the repository

git clone https://github.com/Nyazdeveloper/hr-system-tornet.git
cd hr-system-tornet


2. Install dependencies
composer install
cp .env.example .env


4. Generate application key
php artisan key:generate

5. Configure your database
Open  .env and set your database credentials:
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hr_system
DB_USERNAME=root
DB_PASSWORD=

6. Run migrations and seed fake data
php artisan migrate:fresh --seed

7. Configure mail
MAIL_MAILER=log

8. Start the server
php artisan serve

The API will be available at http://127.0.0.1:8000

Running Tests

Create a test database first:

CREATE DATABASE hr_system_test;
or 
use hr_system <Your Actual Database>


Create .env.testing:
env
APP_ENV=testing
APP_KEY=base64:YOUR_KEY_HERE
DB_DATABASE=hr_system_test
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
CACHE_STORE=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync


Run tests:
php artisan test
API Endpoints

Authentication
Method  Endpoint           Description 
---------------------------------------------------------
POST    `/api/v1/register`  Register a new user 
POST    `/api/v1/login`     Login and get token 
POST    `/api/v1/logout`    Logout (requires auth) 

Employees
Method  Endpoint                        Description 
-------------------------------------------------------
GET     `/api/v1/employees`             List all employees 
GET     `/api/v1/employees?name=john`   Search by name 
GET     `/api/v1/employees?salary=5000` Search by salary 
POST    `/api/v1/employees`             Create employee 
GET     `/api/v1/employees/{id}`        Show employee 
PUT     `/api/v1/employees/{id}`        Update employee
DELETE  `/api/v1/employees/{id}`        Delete employee
GET     `/api/v1/employees/{id}/hierarchy`Get manager chain (names) 
GET     `/api/v1/employees/{id}/hierarchy-with-salary` Get manager chain (names + salaries) 
GET     `/api/v1/employees/no-salary-change/{months}`  Employees without salary change 
GET     `/api/v1/employees/export`       Export employees as CSV 
POST    `/api/v1/employees/import`       Import employees from CSV 

Positions
Method  Endpoint                  Description 
-------------------------------------------------------------------------------
GET     `/api/v1/positions`       List all positions
POST    `/api/v1/positions`       Create position
GET     `/api/v1/positions/{id}`  Show position
PUT     `/api/v1/positions/{id}`  Update position
DELETE  `/api/v1/positions/{id}`  Delete position

Authentication

All endpoints except `register` and `login` require a Bearer token:
Authorization: Bearer YOUR_TOKEN_HERE
Rate Limiting

- Auth endpoints: 5 requests per minute
- All other endpoints: 10 requests per minute
Artisan Commands

Delete employee logs older than 1 month
php artisan logs:delete-old

Remove all log files
php artisan logs:remove-files

Insert fake employees (with progress bar)
php artisan employees:insert {count}

Export database to SQL file
php artisan db:export

Export employees to JSON file
php artisan employees:export-json

Default Admin Credentials

After seeding:
- Email: admin@hr.com
- Password: password123

Testing

Terminal Tests (Automated)

Run all 30 automated tests:
php artisan test

Expected output:
PASS  Tests\Feature\AuthTest
✓ user can register
✓ user can login
✓ login fails with wrong password
✓ user can logout
✓ register requires email

PASS  Tests\Feature\EmployeeTest
✓ can list employees
✓ can create employee
✓ cannot create second founder
✓ cannot create non founder without manager
✓ can show employee
✓ can update employee
✓ can delete employee
✓ cannot delete employee with subordinates
✓ salary change creates history
✓ salary change sends email to employee
✓ salary change notifies manager chain
✓ no salary history when salary unchanged
✓ can get hierarchy
✓ can get hierarchy with salary
✓ can search by name
✓ can search by salary
✓ no salary change returns employees with no history
✓ no salary change excludes recently updated
✓ unauthenticated request is rejected

PASS  Tests\Feature\PositionTest
✓ can list positions
✓ can create position
✓ cannot create duplicate position
✓ can update position
✓ can delete position

Tests: 30 passed (66 assertions)

Postman Tests (Manual)

Step 1 — Start the server

php artisan serve

Step 2 — Import the collection
- Open Postman
- Import `postman_collection.json` from the project root
- Set the `base_url` variable to `http://127.0.0.1:8000`

Step 3 — Login and get token
- POST `/api/v1/login`
- Body:
```json
{
    "email": "admin@hr.com",
    "password": "password123"
}
```
- Copy the token from the response

Step 4 — Add token to requests
- On each request → Authorization tab → Bearer Token → paste token

Step 5 — Test endpoints in order

| # | Method | Endpoint | Expected |
|---|--------|----------|----------|
| 1 | POST | `/api/v1/register` | 201 + token |
| 2 | POST | `/api/v1/login` | 200 + token |
| 3 | GET | `/api/v1/employees` | 200 + list |
| 4 | POST | `/api/v1/employees` | 201 + employee |
| 5 | GET | `/api/v1/employees/1` | 200 + employee |
| 6 | PUT | `/api/v1/employees/1` | 200 + updated |
| 7 | GET | `/api/v1/employees/1/hierarchy` | 200 + names array |
| 8 | GET | `/api/v1/employees/1/hierarchy-with-salary` | 200 + name:salary |
| 9 | GET | `/api/v1/employees/no-salary-change/3` | 200 + list |
| 10 | GET | `/api/v1/employees/export` | CSV download |
| 11 | GET | `/api/v1/positions` | 200 + list |
| 12 | POST | `/api/v1/logout` | 200 + message |

