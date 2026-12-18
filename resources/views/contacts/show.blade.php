@extends('layouts.app')

@section('title', 'Contact Details')

@section('content')
    <div class="max-w-lg bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-4">
        <h1 class="text-xl font-bold text-slate-900">Contact Details</h1>

        <div class="space-y-2 text-sm">
            <p><span class="font-medium text-slate-700">ID:</span> {{ $contact->id }}</p>
            <p><span class="font-medium text-slate-700">Name:</span> {{ $contact->name }}</p>
            <p><span class="font-medium text-slate-700">Email:</span> {{ $contact->email }}</p>
            <p><span class="font-medium text-slate-700">Created At:</span> {{ $contact->created_at?->format('M d, Y') }}</p>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <a href="{{ route('contacts.edit', $contact) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">Edit Contact</a>
            <a href="{{ route('contacts.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back to Contacts</a>
        </div>
    </div>
@endsection
