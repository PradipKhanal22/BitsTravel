<x-public.layouts.main title="Testimonials">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Reviews</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">What Travelers Say</h1>
                <p class="text-white/80 text-lg">Real stories from happy travelers who explored the world with us.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Testimonials']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="swiper testimonial-swiper pb-12">
                <div class="swiper-wrapper">
                    @forelse($testimonials as $testimonial)
                        <div class="swiper-slide">
                            <x-public.testimonial-card
                                :avatar="$testimonial->image_url"
                                :name="$testimonial->name"
                                :location="$testimonial->designation"
                                :rating="$testimonial->rating"
                                :text="$testimonial->review"
                            />
                        </div>
                    @empty
                        <div class="swiper-slide">
                            <div class="text-center py-12">
                                <p class="text-dark-400">No testimonials available yet.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <x-public.newsletter />

    @push('styles')
    <style>
        .testimonial-swiper {
            overflow: hidden;
            position: relative;
        }
        .testimonial-swiper .swiper-wrapper {
            transition-timing-function: linear;
        }
        .testimonial-swiper .swiper-slide {
            height: auto;
        }
        .testimonial-swiper .swiper-slide > div {
            height: 100%;
        }
        .testimonial-swiper .swiper-pagination {
            position: relative;
            margin-top: 1rem;
        }
        .testimonial-swiper .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: #d1d5db;
            opacity: 1;
            transition: all 0.3s ease;
        }
        .testimonial-swiper .swiper-pagination-bullet-active {
            background: #0fa7b4;
            width: 12px;
            height: 12px;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.testimonial-swiper', {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 24,
                grabCursor: true,
                mousewheel: {
                    enabled: true,
                    forceToAxis: true,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    },
                },
                speed: 600,
                freeMode: false,
            });
        });
    </script>
    @endpush
</x-public.layouts.main>
