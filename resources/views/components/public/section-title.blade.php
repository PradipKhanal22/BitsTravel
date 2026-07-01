@props(['title', 'subtitle' => '', 'center' => true, 'light' => false])

<div class="mb-12 {{ $center ? 'text-center' : '' }}">
    @if($subtitle)
        <span class="inline-block text-sm font-semibold {{ $light ? 'text-secondary' : 'text-primary' }} uppercase tracking-wider mb-3">
            {{ $subtitle }}
        </span>
    @endif
    <h2 class="text-3xl md:text-4xl font-bold {{ $light ? 'text-white' : 'text-dark' }}">
        {!! $title !!}
    </h2>
    @if($slot)
        <p class="mt-4 text-lg {{ $light ? 'text-white/70' : 'text-dark-500' }} max-w-2xl {{ $center ? 'mx-auto' : '' }}">
            {{ $slot }}
        </p>
    @endif
</div>
