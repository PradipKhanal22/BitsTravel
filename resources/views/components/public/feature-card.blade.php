@props(['icon', 'title', 'description' => ''])

<div class="text-center p-6 rounded-2xl bg-white border border-gray-100 hover:border-primary-200 transition-all duration-300 hover:shadow-soft group">
    <div class="w-16 h-16 mx-auto mb-4 bg-primary-50 rounded-2xl flex items-center justify-center group-hover:bg-primary group-hover:scale-110 transition-all duration-300">
        @if($icon)
            <span class="text-primary group-hover:text-white transition-colors">{!! $icon !!}</span>
        @else
            {{ $slot }}
        @endif
    </div>
    <h3 class="text-lg font-bold text-dark mb-2">{{ $title }}</h3>
    @if($description)
        <p class="text-sm text-dark-500">{{ $description }}</p>
    @endif
</div>
