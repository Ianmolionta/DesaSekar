@props(['color' => 'blue'])

<button class="bg-{{ $color }}-600 hover:bg-{{ $color }}-700 text-white px-4 py-2 rounded">
    {{ $slot }}
</button>
