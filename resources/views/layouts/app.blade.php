<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restaurant')</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f6f5f2; color: #1b1d27; }
        nav { background: #1b1d27; padding: 12px 24px; display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
        nav a, nav button { color: #fff; text-decoration: none; background: none; border: 0; font: inherit; cursor: pointer; }
        nav .spacer { flex: 1; }
        main { max-width: 900px; margin: 24px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 8px 12px; border-bottom: 1px solid #e3e1da; text-align: left; }
        th { background: #1b1d27; color: #fff; }
        .button, button[type=submit] { background: #e8503f; color: #fff; border: 0; padding: 6px 12px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .alert { background: #dff3e4; border: 1px solid #8ccf9b; padding: 10px; margin: 12px 0; border-radius: 4px; }
        .alert-error { background: #fbe0dd; border-color: #e8503f; }
        .error { color: #c0291b; font-size: 0.9em; margin-bottom: 8px; }
        label { display: block; margin-top: 12px; font-weight: 600; }
        input, select { padding: 6px; width: 100%; max-width: 360px; box-sizing: border-box; }
        form.inline { display: inline; }
        .card { background: #fff; padding: 16px; border-radius: 6px; }
    </style>
</head>
<body>
<nav>
    <a href="{{ url('/') }}">Home</a>
    <a href="{{ route('menuitems.index') }}">Menu</a>
    <a href="{{ route('sections.index') }}">Sections</a>
    @auth('customer')
        <a href="{{ route('cart.index') }}">Cart</a>
        <a href="{{ route('orders.mine') }}">My orders</a>
    @endauth
    <span class="spacer"></span>
    @auth('employee')
        <a href="{{ route('orders.index') }}">Orders</a>
        <a href="{{ route('employees.index') }}">Employees</a>
        <form class="inline" method="POST" action="{{ route('employee.logout') }}">
            @csrf
            <button type="submit">Log out ({{ auth('employee')->user()->name }})</button>
        </form>
    @endauth
    @auth('customer')
        <a href="{{ route('customers.me') }}">My profile</a>
    @endauth
    @guest('customer')
        @guest('employee')
            <a href="{{ route('cart.index') }}">Cart</a>
            <a href="{{ route('customers.login') }}">Customer login</a>
            <a href="{{ route('customers.register') }}">Register</a>
            <a href="{{ route('employee.login') }}">Employee login</a>
        @endguest
    @endguest
</nav>
<main>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
