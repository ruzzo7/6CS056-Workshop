@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <h1>Contacts</h1>

    <x-searchbar id="search" placeholder="Search contacts..." />

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($contacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>
                        <a href="{{ route('contacts.show', $contact) }}" class="btn btn-secondary">View</a>
                        @can('manage-contact', $contact)
                            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-secondary">Edit</a>
                            <button type="button" class="btn btn-danger" data-id="{{ $contact->id }}" onclick="openDeleteModal(this)">Delete</button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <h3>No contacts found</h3>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div id="pagination-links" style="margin-top: 12px;">
        {{ $contacts->withQueryString()->links() }}
    </div>

    <x-modal id="contact-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/contacts.js') }}"></script>
@endpush
