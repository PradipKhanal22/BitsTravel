<section class="py-20 bg-gradient-to-br from-primary to-primary-800 relative overflow-hidden">
    {{-- Background Pattern --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/2 translate-y-1/2"></div>
    </div>
    
    <div class="container-custom relative z-10">
        <div class="max-w-2xl mx-auto text-center">
            <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Stay Updated</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Get Exclusive Travel Deals Straight to Your Inbox
            </h2>
            <p class="text-white/70 mb-8">
                Subscribe to our newsletter and never miss a great deal!
            </p>
            
            <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                @csrf
                <input 
                    type="email" 
                    name="email"
                    placeholder="Enter your email address" 
                    class="flex-1 px-5 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:border-secondary transition-colors"
                    required
                >
                <button type="submit" class="btn-secondary whitespace-nowrap">
                    Subscribe
                </button>
            </form>
            
            <p class="text-white/50 text-sm mt-4">
                By subscribing, you agree to our Privacy Policy and consent to receive updates.
            </p>
        </div>
    </div>
</section>
