<form id="delete-confirmation" method="POST" data-mode="delete" class="space-y-4">
    @csrf
    @method('DELETE')

    <p class="text-sm text-slate-600">Are you sure you want to delete this contact?</p>

    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm space-y-1">
        <div><span class="font-medium text-slate-700">Name:</span> {{ $contact->name }}</div>
        <div><span class="font-medium text-slate-700">Email:</span> {{ $contact->email }}</div>
    </div>

    <p class="text-xs text-red-600">This action cannot be undone.</p>

    <div class="flex items-center justify-end gap-2 pt-2">
        <button type="button" class="px-4 py-2 text-sm border border-slate-300 rounded-md hover:bg-slate-50 text-slate-700 cursor-pointer" data-modal-close>Cancel</button>
        <button id="delete-button" data-id="{{ $contact->id }}" type="button" class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md font-medium cursor-pointer" onclick="confirmDelete(this)">Yes, Delete</button>
    </div>
</form>
