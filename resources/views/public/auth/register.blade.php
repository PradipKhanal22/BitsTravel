<x-public.layouts.main title="Register">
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
                <h1 class="text-2xl font-bold text-dark">Create Account</h1>
                <p class="text-dark-500 mt-2">Join us and start your travel journey</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-soft">
                <form class="space-y-5">
                    @if($errors->any())
                        <div class="bg-red-50 text-red-500 text-sm p-4 rounded-xl">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">First Name</label>
                            <input type="text" name="first_name" placeholder="John" class="input-field" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Last Name</label>
                            <input type="text" name="last_name" placeholder="Doe" class="input-field" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Email</label>
                        <input type="email" name="email" placeholder="john@example.com" class="input-field" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Password</label>
                        <input type="password" name="password" placeholder="Create a password" class="input-field" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm your password" class="input-field" required>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="terms" class="text-primary focus:ring-primary rounded" required>
                        <label class="text-sm text-dark-500">I agree to the <a href="#" class="text-primary hover:text-primary-600">Terms & Conditions</a></label>
                    </div>

                    <button type="submit" class="w-full btn-primary">Create Account</button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-dark-500">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-primary font-semibold hover:text-primary-600">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-public.layouts.main>
