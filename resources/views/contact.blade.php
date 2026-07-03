<x-public.layouts.main title="Contact Us">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Get in Touch</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Contact Us</h1>
                <p class="text-white/80 text-lg">Have questions? We'd love to hear from you. Send us a message!</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Contact']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-12">
                {{-- Contact Info --}}
                <div class="space-y-8">
                    <div>
                        <h3 class="text-xl font-bold text-dark mb-6">Contact Information</h3>
                        <p class="text-dark-500 mb-8">Fill up the form and our team will get back to you within 24 hours.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Phone</h4>
                                <p class="text-dark-500">+1 (555) 123-4567</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-tertiary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Email</h4>
                                <p class="text-dark-500">info@bitstravel.com</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-secondary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-dark">Address</h4>
                                <p class="text-dark-500">123 Travel Street, Adventure City, TC 12345</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-dark mb-4">Follow Us</h4>
                        <x-public.social-icons size="md" />
                    </div>
                </div>

                {{-- Contact Form --}}
                <div class="lg:col-span-2">
                    <form action="{{ route('contact.store') }}" method="POST" class="bg-white rounded-3xl p-8 shadow-soft space-y-6">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-dark mb-2">First Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="John" required class="input-field">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-dark mb-2">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 123-4567" class="input-field">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-2">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="How can we help?" required class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-2">Message</label>
                            <textarea name="message" rows="5" placeholder="Tell us more about your inquiry..." required class="input-field resize-none">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary">
                            Send Message
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
