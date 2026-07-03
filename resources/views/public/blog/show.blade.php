<x-public.layouts.main title="{{ $blog->title }}">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">{{ $blog->category?->name ?? 'Blog' }}</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">{{ $blog->title }}</h1>
                <p class="text-white/80 text-lg">{{ $blog->excerpt }}</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Blog', 'href' => route('blog.index')], ['label' => $blog->title]]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    @if($blog->featured_image_url)
                        <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" class="rounded-2xl h-80 w-full object-cover" loading="lazy">
                    @endif

                    <div class="prose prose-lg max-w-none">
                        <div class="text-dark-500 text-lg">{!! $blog->content !!}</div>
                    </div>

                    {{-- Tags --}}
                    @if(!empty($blog->tags) && count($blog->tags) > 0)
                        <div class="flex items-center gap-2 pt-6 border-t border-gray-100">
                            <span class="text-sm text-dark-400">Tags:</span>
                            @foreach($blog->tags as $tag)
                                <span class="bg-gray-100 text-dark-600 text-xs px-3 py-1 rounded-lg">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <span class="text-sm text-dark-400">Share:</span>
                        <x-public.social-icons size="sm" />
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <h3 class="text-lg font-bold text-dark mb-4">Related Posts</h3>
                        <div class="space-y-4">
                            @forelse($relatedBlogs as $relatedBlog)
                                <a href="{{ route('blog.show', $relatedBlog->slug) }}" class="flex gap-3 group">
                                    @if($relatedBlog->featured_image_url)
                                        <img src="{{ $relatedBlog->featured_image_url }}" alt="{{ $relatedBlog->title }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0" loading="lazy">
                                    @endif
                                    <div>
                                        <h4 class="text-sm font-bold text-dark group-hover:text-primary transition-colors line-clamp-2">{{ $relatedBlog->title }}</h4>
                                        <p class="text-xs text-dark-400 mt-1">{{ $relatedBlog->published_at?->format('M d, Y') ?? 'N/A' }}</p>
                                    </div>
                                </a>
                            @empty
                                <p class="text-sm text-dark-400">No related posts.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
