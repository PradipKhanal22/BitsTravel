<x-public.layouts.main title="Forgot Password">
    <div class="min-h-screen flex items-center justify-center py-20 px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-6">
                    <div class="w-12 h-12 bg-secondary rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-dark">Bits<span class="text-secondary">Travel</span></span>
                </a>
                <h1 class="text-2xl font-bold text-dark">Forgot Password?</h1>
                <p class="text-dark-500 mt-2">Enter your email to reset your password</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-soft">
                @if(session('status'))
                    <div class="bg-tertiary-50 text-tertiary text-sm p-4 rounded-xl mb-6">
                        {{ session('status') }}
                    </div>
                @endif

                <form class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Email</label>
                        <input type="email" name="email" placeholder="john@example.com" class="input-field" required>
                    </div>

                    <button type="submit" class="w-full btn-primary">Send Reset Link</button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-dark-500">
                        Remember your password? 
                        <a href="{{ route('login') }}" class="text-primary font-semibold hover:text-primary-600">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-public.layouts.main>
