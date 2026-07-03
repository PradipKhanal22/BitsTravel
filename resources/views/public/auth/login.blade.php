<x-public.layouts.main title="Login">
    <div class="min-h-screen flex items-center justify-center py-20 px-4 bg-gradient-to-br from-primary-50 via-white to-tertiary-50">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-6">
                    <div class="w-12 h-12 bg-secondary rounded-xl flex items-center justify-center shadow-md">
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
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    @if($errors->any())
                        <div class="bg-red-50 text-red-500 text-sm p-4 rounded-xl border border-red-100">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label for="email" class="block text-sm font-medium text-dark mb-1">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" class="input-field" required autofocus autocomplete="username">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="text-sm font-medium text-dark">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-primary hover:text-primary-600 font-medium">Forgot Password?</a>
                            @endif
                        </div>
                        <input type="password" id="password" name="password" placeholder="Enter your password" class="input-field" required autocomplete="current-password">
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember" name="remember" class="text-primary focus:ring-primary rounded border-gray-300" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" class="text-sm text-dark-500">Remember me</label>
                    </div>

                    <button type="submit" class="w-full btn-primary py-3.5">
                        <svg class="w-5 h-5 mr-2 scale-x-[-1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Sign In
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-dark-500">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-primary font-semibold hover:text-primary-600 transition-colors">Sign Up</a>
                    </p>
                </div>
            </div>

            <p class="text-center text-xs text-dark-400 mt-6">
                By signing in, you agree to our
                <a href="{{ route('terms') }}" class="text-primary hover:text-primary-600">Terms of Service</a>
                and
                <a href="{{ route('privacy') }}" class="text-primary hover:text-primary-600">Privacy Policy</a>
            </p>
        </div>
    </div>
</x-public.layouts.main>
