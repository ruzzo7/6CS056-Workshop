@props(['id' => 'app-modal'])

<div id="{{ $id }}" class="modal fixed inset-0 z-50 bg-slate-900/50 items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 w-full max-w-md p-6">
        <div class="modal-header flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h2 class="text-lg font-semibold text-slate-900"></h2>
            <button type="button" class="modal-close text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body"></div>
    </div>
</div>
