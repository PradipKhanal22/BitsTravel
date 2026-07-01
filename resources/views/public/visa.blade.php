<x-public.layouts.main title="Visa Services">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Travel Documents</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Visa Services</h1>
                <p class="text-white/80 text-lg">Hassle-free visa processing for your international travels.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Visa']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-2 gap-12 items-start">
                <div>
                    <h2 class="text-2xl font-bold text-dark mb-6">Check Visa Requirements</h2>
                    <form class="bg-white rounded-2xl p-8 shadow-soft space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Nationality</label>
                            <select class="input-field">
                                <option>Select your country</option>
                                <option>United States</option>
                                <option>United Kingdom</option>
                                <option>Canada</option>
                                <option>Australia</option>
                                <option>India</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Destination</label>
                            <select class="input-field">
                                <option>Select destination</option>
                                <option>Thailand</option>
                                <option>Dubai</option>
                                <option>Schengen</option>
                                <option>United States</option>
                                <option>United Kingdom</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Travel Purpose</label>
                            <select class="input-field">
                                <option>Tourism</option>
                                <option>Business</option>
                                <option>Transit</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Travel Date</label>
                            <input type="date" class="input-field">
                        </div>
                        <button type="submit" class="w-full btn-primary">Check Requirements</button>
                    </form>
                </div>

                <div>
                    <h2 class="text-2xl font-bold text-dark mb-6">Popular Visa Services</h2>
                    <div class="space-y-4">
                        @foreach([
                            ['name' => 'Schengen Visa', 'duration' => '15-20 Days', 'price' => '150', 'description' => 'Access to 26 European countries'],
                            ['name' => 'US Tourist Visa', 'duration' => '30-60 Days', 'price' => '185', 'description' => 'Visit the United States for tourism'],
                            ['name' => 'UK Tourist Visa', 'duration' => '15-20 Days', 'price' => '120', 'description' => 'Explore the United Kingdom'],
                            ['name' => 'Dubai Visa', 'duration' => '3-5 Days', 'price' => '80', 'description' => 'Quick processing for Dubai'],
                        ] as $visa)
                            <div class="bg-white rounded-2xl p-6 shadow-soft flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-dark">{{ $visa['name'] }}</h4>
                                    <p class="text-sm text-dark-400">{{ $visa['description'] }}</p>
                                    <p class="text-xs text-tertiary mt-1">Processing: {{ $visa['duration'] }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-primary">${{ $visa['price'] }}</div>
                                    <button class="text-sm text-primary hover:text-secondary transition-colors">Apply Now</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
