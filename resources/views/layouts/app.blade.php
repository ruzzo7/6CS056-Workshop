<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Contact Management')</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 24px; }
        .btn { padding: 6px 12px; cursor: pointer; border: 1px solid #ccc; background: #f3f4f6; text-decoration: none; color: #111; }
        .btn-danger { background: #dc2626; color: #fff; border-color: #b91c1c; }
        .btn-secondary { background: #e5e7eb; color: #111; }
        .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); align-items: center; justify-content: center; }
        .modal.open { display: flex; }
        .modal-content { background: #fff; padding: 20px; border-radius: 6px; width: 420px; max-width: 90%; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .modal-header h2 { margin: 0; font-size: 1.2rem; }
        .modal-close { background: none; border: none; font-size: 1.25rem; cursor: pointer; }
        .actions { display: flex; gap: 8px; margin-top: 14px; }
        .search-bar { margin-bottom: 14px; }
        .search-bar input { padding: 6px 10px; width: 260px; }
        .empty-state { text-align: center; padding: 12px; color: #555; }
    </style>
</head>
<body>
    <nav>
        @auth
            <a href="{{ route('contacts.index') }}">Contacts</a> |
            <a href="{{ route('contacts.create') }}">Add Contact</a> |
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit">Log out</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login') }}">Log in</a> |
            <a href="{{ route('register') }}">Register</a>
        @endguest
    </nav>
    <hr>
    <main>
        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif
        @if(session('error'))
            <p>{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
