<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Contact Management')</title>
</head>
<body>
    <nav>
        <a href="{{ route('contacts.index') }}">Contacts</a> |
        <a href="{{ route('contacts.create') }}">Add Contact</a>
    </nav>
    <hr>
    <main>
        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
