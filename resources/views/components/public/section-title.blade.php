@props(['title', 'subtitle' => '', 'center' => true, 'light' => false])

<div class="mb-8 md:mb-12 {{ $center ? 'text-center' : '' }}">
    @if($subtitle)
        <span class="inline-block text-xs md:text-sm font-semibold {{ $light ? 'text-secondary' : 'text-primary' }} uppercase tracking-wider mb-2 md:mb-3">
            {{ $subtitle }}
        </span>
    @endif
    <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold {{ $light ? 'text-white' : 'text-dark' }}">
        {!! $title !!}
    </h2>
    @if($slot)
        <p class="mt-3 md:mt-4 text-sm md:text-lg {{ $light ? 'text-white/70' : 'text-dark-500' }} max-w-2xl {{ $center ? 'mx-auto' : '' }}">
            {{ $slot }}
        </p>
    @endif
</div>
