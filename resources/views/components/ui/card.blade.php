@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-gray-200 bg-white text-gray-950 shadow-sm ' . $class]) }}>
    {{ $slot }}
</div>

