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
                @forelse($blogs as $blog)
                    <x-public.blog-card 
                        :image="$blog->featured_image_url"
                        :title="$blog->title"
                        :excerpt="$blog->excerpt"
                        :date="$blog->published_at?->format('M d, Y') ?? 'N/A'"
                        :category="$blog->category?->name ?? 'Uncategorized'"
                        href="{{ route('blog.show', $blog->slug) }}"
                    />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No blog posts available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <x-public.newsletter />
</x-public.layouts.main>
