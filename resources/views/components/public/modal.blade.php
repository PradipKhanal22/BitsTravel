@props(['id', 'title' => null, 'maxWidth' => 'md'])

<div 
    x-data="{ open: false }"
    @open-modal.window="if($event.detail === '{{ $id }}') open = true"
    @close-modal.window="if($event.detail === '{{ $id }}') open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[70] flex items-center justify-center p-4"
>
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="absolute inset-0 bg-dark/60 backdrop-blur-sm"
    ></div>

    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="open = false"
        class="relative bg-white rounded-2xl shadow-large w-full max-h-[90vh] overflow-y-auto
            @if($maxWidth === 'sm') max-w-sm
            @elseif($maxWidth === 'lg') max-w-lg
            @elseif($maxWidth === 'xl') max-w-xl
            @else max-w-md @endif"
    >
        @if($title)
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-dark">{{ $title }}</h3>
                <button @click="open = false" class="p-2 text-dark-400 hover:text-dark hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif
        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
