@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="mb-6">
    <input
        type="text"
        id="{{ $id }}"
        placeholder="{{ $placeholder }}"
        value="{{ request('search') }}"
        class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
    >
</div>
