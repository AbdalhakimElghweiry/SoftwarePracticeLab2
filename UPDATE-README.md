# project2 update: tasks 5, 7, 8, 9, 10, 11, 12

Unzip on top of your project (overwrite when asked), then:

    php artisan migrate        # NOT fresh: just adds orders + order_items
    php artisan test

Overwritten: bootstrap/app.php, routes/web.php, app/Models/{Customer,MenuItem}.php,
app/Http/Controllers/MenuItemController.php, resources/views/{welcome,layouts/app,cart/index}.blade.php,
tests/Pest.php, tests/Feature/EmployeeAuthTest.php
New: Order, OrderItem, OrderController, 2 migrations, orders/mine + orders/index views, tests/Feature/OrderTest.php
