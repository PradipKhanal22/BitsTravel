<x-public.layouts.main title="Blog">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Articles</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Travel Blog</h1>
                <p class="text-white/80 text-lg">Read the latest travel tips, guides, and stories from around the world.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Blog']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Top 10 Beaches You Must Visit in 2025', 'excerpt' => 'Discover the most beautiful beaches around the world that should be on your bucket list.', 'date' => 'May 18, 2025', 'category' => 'Travel Tips', 'image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=600&q=80'],
                    ['title' => 'How to Pack Smart for Any Trip', 'excerpt' => 'Expert packing tips to help you travel light while having everything you need.', 'date' => 'May 15, 2025', 'category' => 'Guides', 'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=600&q=80'],
                    ['title' => 'Best Budget Destinations for 2025', 'excerpt' => 'Explore affordable travel destinations that offer incredible experiences.', 'date' => 'May 10, 2025', 'category' => 'Destinations', 'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80'],
                    ['title' => 'Solo Travel Safety Tips', 'excerpt' => 'Essential safety tips for solo travelers to have a safe and enjoyable trip.', 'date' => 'May 8, 2025', 'category' => 'Safety', 'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&q=80'],
                    ['title' => 'European Food Guide', 'excerpt' => 'A culinary journey through the best food destinations in Europe.', 'date' => 'May 5, 2025', 'category' => 'Food', 'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&q=80'],
                    ['title' => 'Travel Photography Tips', 'excerpt' => 'Capture stunning travel photos with these professional tips and tricks.', 'date' => 'May 1, 2025', 'category' => 'Photography', 'image' => 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=600&q=80'],
                ] as $post)
                    <x-public.blog-card 
                        :image="$post['image']"
                        :title="$post['title']"
                        :excerpt="$post['excerpt']"
                        :date="$post['date']"
                        :category="$post['category']"
                        href="#"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <x-public.newsletter />
</x-public.layouts.main>
