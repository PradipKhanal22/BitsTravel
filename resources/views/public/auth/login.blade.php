<x-public.layouts.main title="Login">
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
                <h1 class="text-2xl font-bold text-dark">Welcome Back</h1>
                <p class="text-dark-500 mt-2">Sign in to your account to continue</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-soft">
                <form class="space-y-5">
                    @if($errors->any())
                        <div class="bg-red-50 text-red-500 text-sm p-4 rounded-xl">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Email</label>
                        <input type="email" name="email" placeholder="john@example.com" class="input-field" required>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-sm font-medium text-dark">Password</label>
                            <a href="{{ route('password.request') }}" class="text-sm text-primary hover:text-primary-600">Forgot Password?</a>
                        </div>
                        <input type="password" name="password" placeholder="Enter your password" class="input-field" required>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="text-primary focus:ring-primary rounded">
                        <label class="text-sm text-dark-500">Remember me</label>
                    </div>

                    <button type="submit" class="w-full btn-primary">Sign In</button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-dark-500">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-primary font-semibold hover:text-primary-600">Sign Up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-public.layouts.main>
