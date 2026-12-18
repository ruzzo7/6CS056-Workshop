@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="max-w-md bg-white border border-slate-200 rounded-xl shadow-sm p-6">
        <h1 class="text-xl font-bold text-slate-900 mb-4">Log in</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" id="password" name="password" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" id="remember" name="remember" value="1" class="rounded border-slate-300">
                Remember me
            </label>

            <div class="flex items-center justify-between pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium cursor-pointer">Log in</button>
                <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:underline">Create an account</a>
            </div>
        </form>
    </div>
@endsection
