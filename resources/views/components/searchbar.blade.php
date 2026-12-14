@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="search-bar">
    <input type="text" id="{{ $id }}" placeholder="{{ $placeholder }}" value="{{ request('search') }}">
</div>
