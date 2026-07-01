<x-public.layouts.main title="Flights">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Air Travel</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Find Cheap Flights</h1>
                <p class="text-white/80 text-lg">Search and compare flights from hundreds of airlines worldwide.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Flights']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="bg-white rounded-2xl shadow-soft p-8 max-w-4xl mx-auto">
                <div x-data="{ tripType: 'roundtrip' }">
                    <div class="flex gap-4 mb-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="trip" value="oneway" x-model="tripType" class="text-primary focus:ring-primary">
                            <span class="text-sm font-medium text-dark">One Way</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="trip" value="roundtrip" x-model="tripType" class="text-primary focus:ring-primary">
                            <span class="text-sm font-medium text-dark">Round Trip</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="trip" value="multicity" x-model="tripType" class="text-primary focus:ring-primary">
                            <span class="text-sm font-medium text-dark">Multi-City</span>
                        </label>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">From</label>
                            <input type="text" placeholder="New York (NYC)" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">To</label>
                            <input type="text" placeholder="Paris (PAR)" class="input-field">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Depart</label>
                            <input type="date" class="input-field">
                        </div>
                        <div x-show="tripType === 'roundtrip'">
                            <label class="block text-sm font-medium text-dark mb-1">Return</label>
                            <input type="date" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Passengers</label>
                            <select class="input-field">
                                <option>1 Adult</option>
                                <option>2 Adults</option>
                                <option>3 Adults</option>
                                <option>4+ Adults</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-dark mb-1">Class</label>
                        <select class="input-field">
                            <option>Economy</option>
                            <option>Premium Economy</option>
                            <option>Business</option>
                            <option>First Class</option>
                        </select>
                    </div>

                    <button class="w-full btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        Search Flights
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
