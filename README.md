# Laravel Role Permission Management System - Laravel `11.x`

A project which manage Role, Permissions and every actions of your Laravel application. A complete solution for Role based Access Control in Laravel.

**Demo:** http://localhost:8000
```
Username - superadmin
password - 12345678
```
## Project Setup
git clone https://github.com/probridge.git
cd laravel-role
composer install

Create database based on env
Create `.env` file by copying `.env.example` file
php artisan key:generate
php artisan migrate --seed

Then finally run project

## How it works
1. Login using Super Admin Credential -
    1. Username - ``
    1. Password - ``
2. Create Admin
3. Create Role
4. Assign Permission to Roles
5. Assign Multiple Role to an admin
6. Check by login with the new credentials.
7. If you've not enough permission to do any task, you'll get a warning message.

### Login & Dashboard Page
### Role Page CRUD
### Admin Pages CRUD
### Other Pages
Role management

# vendor/bin/phpstan analyse . analyze code for errors