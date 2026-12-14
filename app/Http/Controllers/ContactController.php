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
        $query = Gate::allows('access-admin')
            ? Contact::with('user')
            : $request->user()->contacts();

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('email', 'like', $term);
            });
        }

        $contacts = $query->latest()->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'data' => $contacts->items(),
                'pagination' => (string) $contacts->withQueryString()->links(),
            ], 200);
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

    public function delete(Contact $contact)
    {
        Gate::authorize('manage-contact', $contact);

        return view('contacts.partials.delete-confirmation', compact('contact'));
    }

    public function destroy(Request $request, Contact $contact)
    {
        Gate::authorize('manage-contact', $contact);

        $contact->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact deleted successfully!');
    }
}
