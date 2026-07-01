@props(['stats' => []])

<section class="py-16 bg-primary">
    <div class="container-custom">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($stats as $stat)
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-secondary mb-2" x-data x-text="'{{ $stat['value'] }}'"></div>
                    <p class="text-white/80 text-sm md:text-base">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
