<x-public.layouts.main title="Blog Post">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Travel Tips</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Top 10 Beaches You Must Visit in 2025</h1>
                <p class="text-white/80 text-lg">Discover the most beautiful beaches around the world.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Blog', 'href' => route('blog.index')], ['label' => 'Top 10 Beaches']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80" alt="Beach" class="rounded-2xl h-80 w-full object-cover" loading="lazy">

                    <div class="prose prose-lg max-w-none">
                        <p class="text-dark-500 text-lg">There's nothing quite like the feeling of sand between your toes and the sound of waves crashing on the shore. Whether you're looking for a tropical paradise or a rugged coastline, we've compiled a list of the top 10 beaches you must visit in 2025.</p>
                        
                        <h2 class="text-2xl font-bold text-dark">1. Whitehaven Beach, Australia</h2>
                        <p class="text-dark-500">Located in the heart of the Great Barrier Reef, Whitehaven Beach is known for its pristine white silica sand and crystal-clear turquoise waters.</p>

                        <h2 class="text-2xl font-bold text-dark">2. Grace Bay, Turks and Caicos</h2>
                        <p class="text-dark-500">With its powdery white sand and calm, clear waters, Grace Bay is consistently ranked as one of the best beaches in the world.</p>

                        <h2 class="text-2xl font-bold text-dark">3. Navagio Beach, Greece</h2>
                        <p class="text-dark-500">Also known as Shipwreck Beach, this stunning cove is surrounded by towering limestone cliffs and crystal-clear waters.</p>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <span class="text-sm text-dark-400">Share:</span>
                        <x-public.social-icons size="sm" />
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <h3 class="text-lg font-bold text-dark mb-4">Popular Posts</h3>
                        <div class="space-y-4">
                            @foreach([
                                ['title' => 'How to Pack Smart for Any Trip', 'date' => 'May 15, 2025', 'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=100&q=80'],
                                ['title' => 'Best Budget Destinations for 2025', 'date' => 'May 10, 2025', 'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=100&q=80'],
                                ['title' => 'Solo Travel Safety Tips', 'date' => 'May 8, 2025', 'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=100&q=80'],
                            ] as $post)
                                <a href="#" class="flex gap-3 group">
                                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0" loading="lazy">
                                    <div>
                                        <h4 class="text-sm font-bold text-dark group-hover:text-primary transition-colors line-clamp-2">{{ $post['title'] }}</h4>
                                        <p class="text-xs text-dark-400 mt-1">{{ $post['date'] }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
