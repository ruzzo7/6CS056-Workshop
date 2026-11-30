@extends('layouts.app')

@section('title', 'Contact Details')

@section('content')
    <h1>Contact Details</h1>

    <p><strong>ID:</strong> {{ $contact->id }}</p>
    <p><strong>Name:</strong> {{ $contact->name }}</p>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Created At:</strong> {{ $contact->created_at }}</p>

    <a href="{{ route('contacts.edit', $contact) }}">Edit Contact</a>
    <br>
    <a href="{{ route('contacts.index') }}">Back to Contacts</a>
@endsection
