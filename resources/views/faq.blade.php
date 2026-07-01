<x-public.layouts.main title="FAQ">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Help Center</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Frequently Asked Questions</h1>
                <p class="text-white/80 text-lg">Find answers to common questions about our services.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'FAQ']]" />

    <section class="section-padding">
        <div class="container-custom max-w-3xl">
            <div class="space-y-4" x-data="{ activeFaq: null }">
                @foreach([
                    ['question' => 'How do I book a tour?', 'answer' => 'Booking a tour is easy! Simply browse our tours, select your preferred package, choose your dates, and proceed to checkout. You will receive a confirmation email with all the details.'],
                    ['question' => 'What payment methods do you accept?', 'answer' => 'We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and bank transfers. All payments are secure and encrypted.'],
                    ['question' => 'Can I cancel or modify my booking?', 'answer' => 'Yes, you can cancel or modify your booking up to 48 hours before the scheduled date. Please check our cancellation policy for specific terms and conditions.'],
                    ['question' => 'Do you offer travel insurance?', 'answer' => 'Yes, we offer comprehensive travel insurance packages that cover trip cancellation, medical emergencies, lost luggage, and more. We highly recommend purchasing insurance for your peace of mind.'],
                    ['question' => 'What is included in the tour packages?', 'answer' => 'Each tour package includes different amenities. Generally, packages include accommodation, transportation, guided tours, and some meals. Please check the specific package details for what is included.'],
                    ['question' => 'How can I contact customer support?', 'answer' => 'You can reach our customer support team via phone at +1 (555) 123-4567, email at support@bitstravel.com, or through our live chat feature. We are available 24/7 to assist you.'],
                ] as $index => $faq)
                    <div class="bg-white rounded-2xl shadow-soft overflow-hidden">
                        <button 
                            @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}"
                            class="w-full flex items-center justify-between p-6 text-left"
                        >
                            <span class="font-bold text-dark">{{ $faq['question'] }}</span>
                            <svg 
                                class="w-5 h-5 text-dark-400 transition-transform duration-300" 
                                :class="activeFaq === {{ $index }} ? 'rotate-180' : ''"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div 
                            x-show="activeFaq === {{ $index }}"
                            x-collapse
                            class="px-6 pb-6"
                        >
                            <p class="text-dark-500">{{ $faq['answer'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <p class="text-dark-500 mb-4">Still have questions?</p>
                <a href="{{ route('contact') }}" class="btn-primary">Contact Us</a>
            </div>
        </div>
    </section>
</x-public.layouts.main>
