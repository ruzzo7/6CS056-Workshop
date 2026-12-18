<aside class="w-full md:w-64 md:min-h-screen bg-slate-900 text-slate-100 flex flex-col justify-between p-6 shrink-0">
    <div>
        <div class="text-xl font-bold text-white tracking-tight mb-6">
            Contact Manager
        </div>

        <nav class="space-y-1">
            @auth
                <a href="{{ route('contacts.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Contacts
                </a>
                <a href="{{ route('contacts.create') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Create Contact
                </a>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Log in
                </a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Register
                </a>
            @endguest
        </nav>
    </div>

    @auth
        <div class="border-t border-slate-800 pt-4 mt-6">
            <div class="text-xs text-slate-400">Logged in as</div>
            <div class="text-sm font-semibold text-white mt-0.5">{{ auth()->user()->name }}</div>
            <div class="text-xs text-slate-400 mb-3 capitalize">{{ auth()->user()->role }}</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition cursor-pointer">
                    Log out
                </button>
            </form>
        </div>
    @endauth
</aside>
