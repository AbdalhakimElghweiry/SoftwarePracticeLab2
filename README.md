# project2 – Restaurant website (Laravel 13, Blade, two session guards)

These files go ON TOP of a fresh Laravel project. They do not include `vendor/`.

## 1. Create the base project
    cd ~/Herd
    laravel new project2        # No starter kit, Pest, SQLite
    cd project2

## 2. Copy this zip's contents into project2/ (overwrite when asked)
Overwrites: bootstrap/app.php, config/auth.php, routes/web.php, database/seeders/DatabaseSeeder.php
Adds: app/, database/migrations/, resources/views/, tests/Feature/

## 3. Build the database and seed it
    php artisan migrate:fresh --seed

Logins created by the seeder:
- admin     admin@example.com    / password123  (role admin)
- operator  operator@example.com / password123  (role operation -> gets 403 on /employees)

## 4. Run and test
    php artisan serve           # or Herd: http://project2.test
    php artisan test

## Tasks included
1. bootstrap/app.php        – employee URLs redirect guests to the employee login
2. routes/web.php           – create/store/edit/update/destroy for menu + sections need an employee
3. EmployeeController       – abort_unless(role === 'admin', 403) in every method
4. SectionController@destroy – refuses to delete a section that has menu items
Plus the "Suggested next steps" fixes (see the chat reply for the list).
