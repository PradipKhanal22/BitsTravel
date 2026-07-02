<x-public.layouts.main title="Register">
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
                <h1 class="text-2xl font-bold text-dark">Create Account</h1>
                <p class="text-dark-500 mt-2">Join us and start your travel journey</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-soft">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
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

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-dark mb-1">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" class="input-field" required autofocus autocomplete="name">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-dark mb-1">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" class="input-field" required autocomplete="username">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-dark mb-1">Password</label>
                        <input type="password" id="password" name="password" placeholder="Create a password" class="input-field" required autocomplete="new-password">
                        <p class="text-xs text-dark-400 mt-1">Must be at least 8 characters</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-dark mb-1">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" class="input-field" required autocomplete="new-password">
                    </div>

                    <div class="flex items-start gap-2">
                        <input type="checkbox" id="terms" name="terms" class="text-primary focus:ring-primary rounded border-gray-300 mt-0.5" required>
                        <label for="terms" class="text-sm text-dark-500">
                            I agree to the 
                            <a href="{{ route('terms') }}" class="text-primary hover:text-primary-600 font-medium">Terms & Conditions</a> 
                            and 
                            <a href="{{ route('privacy') }}" class="text-primary hover:text-primary-600 font-medium">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="w-full btn-primary py-3.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Create Account
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-dark-500">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-primary font-semibold hover:text-primary-600 transition-colors">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-public.layouts.main>