@props(['icon', 'title', 'value' => '0', 'suffix' => ''])

<div class="text-center p-6">
    <div class="w-16 h-16 mx-auto mb-4 bg-white/10 rounded-2xl flex items-center justify-center">
        @if($icon)
            <span class="text-secondary text-2xl">{!! $icon !!}</span>
        @else
            {{ $slot }}
        @endif
    </div>
    <div class="text-3xl md:text-4xl font-bold text-white mb-2" 
        x-data="{ count: 0, target: {{ intval($value) }} }" 
        x-init="setTimeout(() => {
            let interval = setInterval(() => {
                if(count < target) {
                    count += Math.ceil(target / 50);
                    if(count > target) count = target;
                } else {
                    clearInterval(interval);
                }
            }, 30);
        }, 500)"
    >
        <span x-text="count"></span>{{ $suffix }}
    </div>
    <p class="text-white/70 text-sm">{{ $title }}</p>
</div>
