@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 rounded-lg border px-4 py-3 text-sm font-medium {{ $type === 'error' ? 'border-red-200 bg-red-50 text-red-700' : 'border-green-200 bg-green-50 text-green-800' }}">
        {{ session($type) }}
    </div>
@endif
