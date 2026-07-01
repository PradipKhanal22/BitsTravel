<x-public.layouts.main title="Dashboard">
    <section class="pt-28 pb-20">
        <div class="container-custom">
            <div class="bg-white rounded-3xl p-8 shadow-soft">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-2xl font-bold text-dark">Welcome back, {{ auth()->user()->name ?? 'Traveler' }}!</h1>
                        <p class="text-dark-500">Manage your bookings and account settings.</p>
                    </div>
                    <a href="{{ route('tours.index') }}" class="btn-primary">Explore Tours</a>
                </div>

                <div class="grid md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-primary-50 rounded-2xl p-6">
                        <div class="text-3xl font-bold text-primary mb-1">3</div>
                        <div class="text-sm text-dark-500">Active Bookings</div>
                    </div>
                    <div class="bg-tertiary-50 rounded-2xl p-6">
                        <div class="text-3xl font-bold text-tertiary mb-1">12</div>
                        <div class="text-sm text-dark-500">Completed Trips</div>
                    </div>
                    <div class="bg-secondary-50 rounded-2xl p-6">
                        <div class="text-3xl font-bold text-secondary mb-1">$2,450</div>
                        <div class="text-sm text-dark-500">Total Saved</div>
                    </div>
                    <div class="bg-purple-50 rounded-2xl p-6">
                        <div class="text-3xl font-bold text-purple-500 mb-1">Gold</div>
                        <div class="text-sm text-dark-500">Membership Tier</div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-bold text-dark mb-4">Upcoming Bookings</h3>
                        <div class="space-y-4">
                            @foreach([
                                ['title' => 'Bali Paradise Escape', 'date' => 'Dec 15-21, 2025', 'status' => 'Confirmed', 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=100&q=80'],
                                ['title' => 'Tokyo City Tour', 'date' => 'Jan 5-10, 2026', 'status' => 'Pending', 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=100&q=80'],
                            ] as $booking)
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                    <img src="{{ $booking['image'] }}" alt="{{ $booking['title'] }}" class="w-16 h-16 rounded-xl object-cover" loading="lazy">
                                    <div class="flex-1">
                                        <h4 class="font-bold text-dark text-sm">{{ $booking['title'] }}</h4>
                                        <p class="text-xs text-dark-400">{{ $booking['date'] }}</p>
                                    </div>
                                    <span class="badge {{ $booking['status'] === 'Confirmed' ? 'bg-tertiary-50 text-tertiary' : 'bg-secondary-50 text-secondary-700' }}">
                                        {{ $booking['status'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-dark mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="{{ route('tours.index') }}" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                                <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                                    <svg class="w-6 h-6 text-primary group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-dark text-sm">Browse Tours</h4>
                                    <p class="text-xs text-dark-400">Discover amazing destinations</p>
                                </div>
                            </a>
                            <a href="{{ route('booking.index') }}" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                                <div class="w-12 h-12 bg-tertiary-50 rounded-xl flex items-center justify-center group-hover:bg-tertiary group-hover:text-white transition-all">
                                    <svg class="w-6 h-6 text-tertiary group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-dark text-sm">New Booking</h4>
                                    <p class="text-xs text-dark-400">Plan your next adventure</p>
                                </div>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                                <div class="w-12 h-12 bg-secondary-50 rounded-xl flex items-center justify-center group-hover:bg-secondary group-hover:text-dark transition-all">
                                    <svg class="w-6 h-6 text-secondary group-hover:text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-dark text-sm">Account Settings</h4>
                                    <p class="text-xs text-dark-400">Manage your profile</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
