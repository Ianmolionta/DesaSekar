@props(['type' => 'gray'])

@php
$colors = [
 'success' => 'bg-green-100 text-green-700',
 'warning' => 'bg-yellow-100 text-yellow-700',
 'danger'  => 'bg-red-100 text-red-700',
 'info'    => 'bg-blue-100 text-blue-700',
 'gray'    => 'bg-gray-100 text-gray-700',
];
@endphp

<span class="px-3 py-1 rounded-full text-sm {{ $colors[$type] }}">
    {{ $slot }}
</span>
