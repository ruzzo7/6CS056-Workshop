<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Contact Management')</title>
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
</body>
</html>
