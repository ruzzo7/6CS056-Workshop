<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if (Gate::allows('access-admin')) {
            $contacts = Contact::with('user')->latest()->get();
        } else {
            $contacts = $request->user()->contacts()->latest()->get();
        }

        return view('contacts.index', [
            'contacts' => $contacts,
        ]);
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(StoreContactRequest $request)
    {
        $contact = $request->user()->contacts()->create($request->validated());

        return redirect()
            ->route('contacts.index')
            ->with('success', "Contact {$contact->name} created successfully!");
    }

    public function show(Contact $contact)
    {
        Gate::authorize('manage-contact', $contact);

        return view('contacts.show', [
            'contact' => $contact,
        ]);
    }

    public function edit(Contact $contact)
    {
        Gate::authorize('manage-contact', $contact);

        return view('contacts.edit', [
            'contact' => $contact,
        ]);
    }

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        Gate::authorize('manage-contact', $contact);

        $contact->update($request->validated());

        return redirect()
            ->route('contacts.show', $contact)
            ->with('success', 'Contact updated successfully!');
    }

    public function destroy(Contact $contact)
    {
        Gate::authorize('manage-contact', $contact);

        $contact->delete();

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact deleted successfully!');
    }
}
