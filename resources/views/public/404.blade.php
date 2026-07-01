<x-public.layouts.main title="404 - Page Not Found">
    <div class="min-h-screen flex items-center justify-center py-20 px-4">
        <div class="text-center max-w-md">
            <div class="mb-8">
                <span class="text-8xl font-bold text-primary">404</span>
            </div>
            <h1 class="text-3xl font-bold text-dark mb-4">Page Not Found</h1>
            <p class="text-dark-500 mb-8">Sorry, the page you are looking for doesn't exist or has been moved.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('home') }}" class="btn-primary">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Go Home
                </a>
                <a href="{{ route('contact') }}" class="btn-outline">Contact Support</a>
            </div>
        </div>
    </div>
</x-public.layouts.main>
