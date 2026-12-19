@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 rounded-md border px-4 py-3 text-sm {{ $type === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}">
        {{ session($type) }}
    </div>
@endif