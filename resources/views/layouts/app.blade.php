{{-- Main layout shared by all pages. Each page extends it and fills in "title" and "content". --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- The page's title, or "Restaurant" by default. --}}
    <title>@yield('title', 'Restaurant')</title>
    {{-- Load the two Google fonts. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ---------- Theme variables: colours, corner sizes, shadows, fonts ---------- */
        :root {
            --bg-canvas: #0f1311;
            --bg-canvas-elevated: #141917;
            --surface: #171d1a;
            --surface-elevated: #1f2723;
            --surface-hover: #222b27;
            --surface-nav: rgba(16, 21, 18, 0.88);
            --surface-input: #101412;

            --border: #2a342f;
            --border-strong: #3a4740;

            --text-primary: #f3ede0;
            --text-secondary: #a8b3ac;
            --text-muted: #7f8b83;

            --accent: #d9973e;
            --accent-hover: #e7aa56;
            --accent-active: #c2822b;
            --accent-ink: #15120d;
            --accent-soft: rgba(217, 151, 62, 0.14);
            --accent-ring: rgba(217, 151, 62, 0.34);

            --link: #e7ba76;
            --link-hover: #f7d59e;

            --success-bg: #12281f;
            --success-border: #2b6146;
            --success-text: #9ce3be;

            --error-bg: #2e1518;
            --error-border: #702d34;
            --error-text: #f5abb2;

            --danger: #c9434d;
            --danger-hover: #dc5862;
            --danger-soft: rgba(201, 67, 77, 0.14);
            --danger-border: rgba(201, 67, 77, 0.38);
            --danger-text: #f7afb5;

            --status-pending-bg: rgba(217, 151, 62, 0.16);
            --status-pending-text: #f2c37c;
            --status-pending-border: rgba(217, 151, 62, 0.35);

            --status-preparing-bg: rgba(58, 166, 168, 0.16);
            --status-preparing-text: #90e2e4;
            --status-preparing-border: rgba(58, 166, 168, 0.35);

            --status-delivered-bg: rgba(48, 163, 110, 0.16);
            --status-delivered-text: #9ce3be;
            --status-delivered-border: rgba(48, 163, 110, 0.35);

            --status-cancelled-bg: rgba(201, 67, 77, 0.16);
            --status-cancelled-text: #f7afb5;
            --status-cancelled-border: rgba(201, 67, 77, 0.35);

            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-pill: 999px;

            --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.24);
            --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.34), 0 1px 0 rgba(255, 255, 255, 0.03) inset;

            --font-display: 'Fraunces', Georgia, 'Times New Roman', serif;
            --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* ---------- Base page styles ---------- */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            color-scheme: dark;
        }

        body {
            font-family: var(--font-sans);
            font-size: 15px;
            line-height: 1.6;
            margin: 0;
            min-height: 100vh;
            color: var(--text-primary);
            background-color: var(--bg-canvas);
            background-image:
                radial-gradient(900px 420px at 14% -6%, rgba(217, 151, 62, 0.10), transparent 65%),
                radial-gradient(760px 380px at 88% -8%, rgba(43, 97, 70, 0.14), transparent 62%);
            background-attachment: fixed;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ---------- Navigation ---------- */
        nav {
            position: sticky;
            top: 0;
            z-index: 40;
            background: var(--surface-nav);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 12px 28px;
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.28);
        }

        nav a,
        nav button {
            color: var(--text-secondary);
            text-decoration: none;
            background: transparent;
            border: 1px solid transparent;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.2;
            padding: 8px 13px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: color 0.18s var(--ease), background-color 0.18s var(--ease), border-color 0.18s var(--ease), transform 0.18s var(--ease);
        }

        nav a:first-child {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            padding-left: 8px;
            padding-right: 16px;
            margin-right: 6px;
            position: relative;
        }

        nav a:first-child::after {
            content: '';
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--accent);
            margin-left: 5px;
            vertical-align: middle;
            transform: translateY(-2px);
        }

        nav a:hover,
        nav button:hover {
            color: var(--text-primary);
            background: var(--surface-elevated);
        }

        nav a.is-active {
            color: var(--link-hover);
            background: var(--accent-soft);
            border-color: rgba(217, 151, 62, 0.26);
        }

        nav a:first-child.is-active {
            color: var(--text-primary);
            background: transparent;
            border-color: transparent;
        }

        nav form.inline button[type=submit] {
            color: var(--danger-text);
            background: var(--danger-soft);
            border: 1px solid var(--danger-border);
            padding: 7px 14px;
            font-weight: 600;
            box-shadow: none;
        }

        nav form.inline button[type=submit]:hover {
            color: #fff;
            background: var(--danger);
            border-color: var(--danger);
            transform: translateY(-1px);
        }

        nav .spacer {
            flex: 1;
            min-width: 12px;
        }

        /* ---------- Layout & Typography ---------- */
        main {
            max-width: 960px;
            margin: 36px auto 64px;
            padding: 0 24px;
        }

        h1, h2 {
            font-family: var(--font-display);
            font-weight: 600;
            letter-spacing: -0.025em;
            color: var(--text-primary);
            margin: 0 0 18px;
            line-height: 1.18;
        }

        h1 {
            font-size: clamp(1.9rem, 3.2vw, 2.55rem);
        }

        h1::after {
            content: '';
            display: block;
            width: 44px;
            height: 2px;
            margin-top: 10px;
            border-radius: 2px;
            background: var(--accent);
            opacity: 0.9;
        }

        h2 {
            font-size: 1.45rem;
            margin-top: 34px;
            margin-bottom: 14px;
            color: var(--text-primary);
        }

        p {
            margin: 0 0 14px;
            color: var(--text-secondary);
        }

        p strong {
            color: var(--text-primary);
            font-weight: 600;
        }

        a {
            color: var(--link);
            text-decoration: none;
            transition: color 0.16s var(--ease);
        }

        a:hover {
            color: var(--link-hover);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        ul {
            margin: 10px 0 16px;
            padding-left: 20px;
            color: var(--text-secondary);
        }

        li {
            margin-bottom: 4px;
        }

        /* ---------- Tables ---------- */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-top: 16px;
            font-variant-numeric: tabular-nums;
        }

        th, td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: var(--surface-elevated);
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-bottom: 1px solid var(--border-strong);
        }

        td {
            color: var(--text-primary);
            font-size: 14.5px;
        }

        tr:not(:first-child):hover td {
            background: var(--surface-hover);
        }

        tr:not(:first-child) th {
            background: var(--surface-elevated);
            color: var(--link-hover);
            font-size: 13.5px;
            letter-spacing: 0.04em;
            border-top: 1px solid var(--border-strong);
            border-bottom: 0;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        td a {
            font-weight: 600;
        }

        /* ---------- Buttons ---------- */
        .button,
        button[type=submit] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--accent);
            color: var(--accent-ink);
            border: 1px solid transparent;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            transition: background-color 0.18s var(--ease), border-color 0.18s var(--ease), color 0.18s var(--ease), transform 0.16s var(--ease), box-shadow 0.18s var(--ease);
        }

        .button:hover,
        button[type=submit]:hover {
            background: var(--accent-hover);
            color: var(--accent-ink);
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(217, 151, 62, 0.24);
        }

        .button:active,
        button[type=submit]:active {
            background: var(--accent-active);
            transform: translateY(0);
        }

        main > a.button {
            margin-top: 4px;
            margin-bottom: 4px;
        }

        /* Secondary & Danger button variants */
        button[type=submit].btn-secondary,
        .button.btn-secondary {
            background: var(--surface-elevated);
            color: var(--text-primary);
            border-color: var(--border-strong);
            box-shadow: none;
            padding: 7px 14px;
            font-size: 13.5px;
        }

        button[type=submit].btn-secondary:hover,
        .button.btn-secondary:hover {
            background: #28332d;
            color: var(--link-hover);
            border-color: var(--accent);
            box-shadow: none;
        }

        button[type=submit].btn-danger,
        .button.btn-danger {
            background: var(--danger-soft);
            color: var(--danger-text);
            border-color: var(--danger-border);
            box-shadow: none;
            padding: 7px 14px;
            font-size: 13.5px;
        }

        button[type=submit].btn-danger:hover,
        .button.btn-danger:hover {
            background: var(--danger);
            color: #fff;
            border-color: var(--danger);
            box-shadow: 0 4px 12px rgba(201, 67, 77, 0.28);
        }

        /* Table action cells */
        td form.inline {
            margin-left: 8px;
        }

        /* ---------- Alerts & Validation ---------- */
        .alert {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
            padding: 12px 16px;
            margin: 14px 0 20px;
            border-radius: var(--radius-md);
            font-size: 14.5px;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
        }

        .alert-error {
            background: var(--error-bg);
            border-color: var(--error-border);
            color: var(--error-text);
        }

        .error {
            color: var(--error-text);
            font-size: 13px;
            font-weight: 500;
            margin-top: 5px;
            margin-bottom: 4px;
        }

        /* ---------- Cards ---------- */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px 28px;
            box-shadow: var(--shadow-md);
        }

        .card h1 {
            margin-bottom: 14px;
        }

        .card table {
            box-shadow: none;
            margin-top: 14px;
            border-radius: var(--radius-md);
        }

        .card.order-card {
            margin-bottom: 18px;
        }

        .order-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        /* ---------- Order Status Badges ---------- */
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: var(--radius-pill);
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 0.03em;
            border: 1px solid transparent;
            vertical-align: middle;
        }

        .status-pending {
            background: var(--status-pending-bg);
            color: var(--status-pending-text);
            border-color: var(--status-pending-border);
        }

        .status-preparing {
            background: var(--status-preparing-bg);
            color: var(--status-preparing-text);
            border-color: var(--status-preparing-border);
        }

        .status-delivered {
            background: var(--status-delivered-bg);
            color: var(--status-delivered-text);
            border-color: var(--status-delivered-border);
        }

        .status-cancelled {
            background: var(--status-cancelled-bg);
            color: var(--status-cancelled-text);
            border-color: var(--status-cancelled-border);
        }

        /* ---------- Forms & Inputs ---------- */
        main > form:not(.order-submit-form) {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px 28px 28px;
            max-width: 480px;
            box-shadow: var(--shadow-md);
            margin-top: 10px;
        }

        .order-submit-form {
            margin-top: 16px;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: 0.01em;
        }

        label:first-of-type {
            margin-top: 0;
        }

        input,
        select {
            padding: 10px 13px;
            width: 100%;
            max-width: 100%;
            background: var(--surface-input);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            font: inherit;
            font-size: 14.5px;
            transition: border-color 0.16s var(--ease), box-shadow 0.16s var(--ease), background-color 0.16s var(--ease);
        }

        select {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            padding-right: 36px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12' fill='none'%3E%3Cpath d='M2.5 4.5L6 8L9.5 4.5' stroke='%23a8b3ac' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        input:hover,
        select:hover {
            border-color: #4b5b52;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-ring);
            background: #131816;
        }

        .qty-input {
            width: 72px;
            padding: 6px 8px;
            text-align: center;
            margin-right: 6px;
            font-variant-numeric: tabular-nums;
        }

        .status-select {
            width: auto;
            min-width: 146px;
            padding: 8px 34px 8px 12px;
        }

        main > form:not(.order-submit-form) p:last-child {
            margin-top: 22px;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        form.inline {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-wrap: nowrap;
        }

        /* ---------- Focus Accessibility ---------- */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        /* ---------- Selection & Scrollbar ---------- */
        ::selection {
            background: var(--accent-soft);
            color: var(--link-hover);
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 680px) {
            nav {
                padding: 10px 14px;
                gap: 4px;
            }

            nav a:first-child {
                padding-right: 10px;
                margin-right: 2px;
            }

            nav a,
            nav button {
                padding: 6px 10px;
                font-size: 13.5px;
            }

            nav .spacer {
                display: none;
            }

            main {
                margin: 24px auto 48px;
                padding: 0 14px;
            }

            .card,
            main > form:not(.order-submit-form) {
                padding: 18px;
            }

            table {
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            th, td {
                padding: 10px 12px;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
{{-- Navigation bar. "is-active" highlights the current page. --}}
<nav>
    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'is-active' : '' }}">Home</a>
    <a href="{{ route('menuitems.index') }}" class="{{ request()->routeIs('menuitems.*') ? 'is-active' : '' }}">Menu</a>
    <a href="{{ route('sections.index') }}" class="{{ request()->routeIs('sections.*') ? 'is-active' : '' }}">Sections</a>
    {{-- Links for logged-in customers. --}}
    @auth('customer')
        <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'is-active' : '' }}">Cart</a>
        <a href="{{ route('orders.mine') }}" class="{{ request()->routeIs('orders.mine') ? 'is-active' : '' }}">My orders</a>
    @endauth
    <span class="spacer"></span>
    {{-- Links and logout button for logged-in employees. --}}
    @auth('employee')
        <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.index') ? 'is-active' : '' }}">Orders</a>
        <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'is-active' : '' }}">Employees</a>
        <form class="inline" method="POST" action="{{ route('employee.logout') }}">
            @csrf
            <button type="submit">Log out ({{ auth('employee')->user()->name }})</button>
        </form>
    @endauth
    {{-- Profile link for customers. --}}
    @auth('customer')
        <a href="{{ route('customers.me') }}" class="{{ request()->routeIs('customers.me') ? 'is-active' : '' }}">My profile</a>
    @endauth
    {{-- Links for visitors who are not logged in at all. --}}
    @guest('customer')
        @guest('employee')
            <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'is-active' : '' }}">Cart</a>
            <a href="{{ route('customers.login') }}" class="{{ request()->routeIs('customers.login') ? 'is-active' : '' }}">Customer login</a>
            <a href="{{ route('customers.register') }}" class="{{ request()->routeIs('customers.register') ? 'is-active' : '' }}">Register</a>
            <a href="{{ route('employee.login') }}" class="{{ request()->routeIs('employee.login') ? 'is-active' : '' }}">Employee login</a>
        @endguest
    @endguest
</nav>
{{-- Page body: one-time success/error messages, then the page's content. --}}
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
