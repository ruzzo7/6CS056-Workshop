@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">All Contacts</h1>
            <p class="text-sm text-slate-500 mt-0.5">Manage and track your contacts</p>
        </div>
        <a href="{{ route('contacts.create') }}" class="text-sm font-medium text-slate-700 hover:text-blue-600 transition">
            + Create Contact
        </a>
    </div>

    <x-searchbar id="search" placeholder="Search contacts..." />

    <div id="contacts-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($contacts as $contact)
            <x-contact-card :contact="$contact" />
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-500">
                <h3 class="text-base font-semibold text-slate-700">No contacts found</h3>
                <p class="text-sm mt-1">Create a new contact to get started.</p>
            </div>
        @endforelse
    </div>

    <div id="pagination-links" class="mt-6">
        {{ $contacts->withQueryString()->links() }}
    </div>

    <x-modal id="contact-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/contacts.js') }}"></script>
@endpush
