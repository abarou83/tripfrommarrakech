@props([
    'width' => 'w-56',
])

<div x-data="{ open: false }" class="relative inline-block text-left">
    <button type="button"
        @click="open = !open"
        @click.away="open = false"
        @keydown.escape.window="open = false"
        @keydown.tab="open = false"
        class="inline-flex justify-center w-10 h-10 items-center rounded-full border border-gray-200 bg-white text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        <i class="fas fa-ellipsis-vertical"></i>
    </button>

    <div x-cloak
        x-show="open"
        x-transition.origin.top.right
        class="absolute right-0 mt-2 {{ $width }} rounded-lg shadow-xl bg-white ring-1 ring-black ring-opacity-5 z-[1000]">
        <div class="py-1 text-sm text-gray-700">
            {{ $slot }}
        </div>
    </div>
</div>
