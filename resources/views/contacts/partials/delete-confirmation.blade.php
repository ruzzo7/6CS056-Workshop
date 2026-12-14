<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')

    <p>Are you sure you want to delete this contact?</p>

    <div><strong>Name:</strong> {{ $contact->name }}</div>
    <div><strong>Email:</strong> {{ $contact->email }}</div>

    <p>This action cannot be undone.</p>

    <div class="actions">
        <button id="delete-button" data-id="{{ $contact->id }}" type="button" class="btn btn-danger" onclick="confirmDelete(this)">Yes, Delete</button>
        <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
    </div>
</form>
