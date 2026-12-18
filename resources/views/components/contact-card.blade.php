@props(['contact'])

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 flex flex-col justify-between">
    <div>
        <h3 class="text-lg font-semibold text-slate-900">{{ $contact->name }}</h3>
        <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $contact->email }}</p>

        <div class="mt-4 flex items-center justify-between text-xs">
            <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full font-medium">
                Contact
            </span>
            <span class="text-slate-500">
                Added: {{ $contact->created_at?->format('M d, Y') }}
            </span>
        </div>
    </div>

    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <a href="{{ route('contacts.show', $contact) }}" class="px-3 py-1.5 text-sm border border-slate-300 rounded-md hover:bg-slate-50 text-slate-700 font-medium transition">
                View
            </a>
            @can('manage-contact', $contact)
                <a href="{{ route('contacts.edit', $contact) }}" class="px-3 py-1.5 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium transition">
                    Edit
                </a>
            @endcan
        </div>

        @can('manage-contact', $contact)
            <button type="button" class="px-3 py-1.5 text-sm bg-red-50 hover:bg-red-100 text-red-600 rounded-md font-medium transition cursor-pointer" data-id="{{ $contact->id }}" onclick="openDeleteModal(this)">
                Delete
            </button>
        @endcan
    </div>
</div>
