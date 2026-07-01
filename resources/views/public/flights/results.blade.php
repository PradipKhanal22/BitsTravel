<x-public.layouts.main title="Flight Results">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Flights</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Available Flights</h1>
                <p class="text-white/80 text-lg">NYC to PAR • May 24, 2025 • 1 Passenger</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Flights', 'href' => route('flights')], ['label' => 'Search Results']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-4 gap-8">
                {{-- Filters Sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <h3 class="font-bold text-dark mb-4">Filters</h3>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-dark mb-2">Stops</label>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" checked class="text-primary focus:ring-primary rounded">
                                        <span class="text-sm text-dark-600">Non-stop</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" class="text-primary focus:ring-primary rounded">
                                        <span class="text-sm text-dark-600">1 Stop</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" class="text-primary focus:ring-primary rounded">
                                        <span class="text-sm text-dark-600">2+ Stops</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-dark mb-2">Price Range</label>
                                <input type="range" class="w-full" min="0" max="2000" value="1000">
                                <div class="flex justify-between text-xs text-dark-400 mt-1">
                                    <span>$0</span>
                                    <span>$2,000</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-dark mb-2">Departure Time</label>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" checked class="text-primary focus:ring-primary rounded">
                                        <span class="text-sm text-dark-600">Morning (6AM - 12PM)</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" checked class="text-primary focus:ring-primary rounded">
                                        <span class="text-sm text-dark-600">Afternoon (12PM - 6PM)</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" class="text-primary focus:ring-primary rounded">
                                        <span class="text-sm text-dark-600">Evening (6PM - 12AM)</span>
                                    </label>
                                </div>
                            </div>

                            <button class="w-full btn-primary">Apply Filters</button>
                        </div>
                    </div>
                </div>

                {{-- Flight Results --}}
                <div class="lg:col-span-3 space-y-4">
                    @foreach([
                        ['airline' => 'Emirates', 'flight' => 'EK 202', 'departure' => '08:30 AM', 'arrival' => '10:45 PM', 'duration' => '8h 15m', 'stops' => 'Non-stop', 'price' => '849', 'class' => 'Economy'],
                        ['airline' => 'Air France', 'flight' => 'AF 008', 'departure' => '02:15 PM', 'arrival' => '04:30 AM +1', 'duration' => '8h 15m', 'stops' => 'Non-stop', 'price' => '920', 'class' => 'Economy'],
                        ['airline' => 'Delta', 'flight' => 'DL 264', 'departure' => '06:00 PM', 'arrival' => '08:20 AM +1', 'duration' => '8h 20m', 'stops' => 'Non-stop', 'price' => '795', 'class' => 'Economy'],
                    ] as $flight)
                        <div class="bg-white rounded-2xl p-6 shadow-soft hover:shadow-medium transition-all">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-center gap-6">
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-dark">{{ $flight['departure'] }}</div>
                                        <div class="text-xs text-dark-400">NYC</div>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <div class="text-xs text-dark-400 mb-1">{{ $flight['duration'] }}</div>
                                        <div class="w-32 h-px bg-gray-300 relative">
                                            <div class="absolute left-1/2 -translate-x-1/2 -top-1 w-2 h-2 bg-primary rounded-full"></div>
                                        </div>
                                        <div class="text-xs text-tertiary font-medium mt-1">{{ $flight['stops'] }}</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-lg font-bold text-dark">{{ $flight['arrival'] }}</div>
                                        <div class="text-xs text-dark-400">PAR</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <div class="text-xs text-dark-400">{{ $flight['airline'] }}</div>
                                        <div class="text-xs text-dark-400">{{ $flight['flight'] }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-primary">${{ $flight['price'] }}</div>
                                        <div class="text-xs text-dark-400">{{ $flight['class'] }}</div>
                                    </div>
                                    <a href="{{ route('booking.index') }}" class="btn-primary whitespace-nowrap">Select</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
