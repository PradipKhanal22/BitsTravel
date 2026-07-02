<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - BitsTravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        secondary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                    },
                },
            },
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { transition: width 0.3s ease; }
        .sidebar.collapsed { width: 70px; }
        .sidebar.collapsed .sidebar-text { display: none; }
        .sidebar.collapsed .logo-text { display: none; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar bg-primary-800 text-white w-64 flex-shrink-0 flex flex-col">
            <!-- Logo -->
            <div class="p-4 border-b border-primary-700">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <i class="fas fa-plane text-2xl text-secondary-400"></i>
                    <span class="logo-text text-xl font-bold">BitsTravel</span>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4">
                <div class="px-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">Main</span>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-tachometer-alt w-6"></i>
                    <span class="sidebar-text ml-3">Dashboard</span>
                </a>

                <div class="px-4 mt-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">Content</span>
                </div>
                <a href="{{ route('admin.destinations.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.destinations.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-map-marker-alt w-6"></i>
                    <span class="sidebar-text ml-3">Destinations</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.categories.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-tags w-6"></i>
                    <span class="sidebar-text ml-3">Tour Categories</span>
                </a>
                <a href="{{ route('admin.tours.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.tours.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-hiking w-6"></i>
                    <span class="sidebar-text ml-3">Tours</span>
                </a>
                <a href="{{ route('admin.packages.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.packages.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-suitcase w-6"></i>
                    <span class="sidebar-text ml-3">Packages</span>
                </a>
                <a href="{{ route('admin.hotels.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.hotels.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-hotel w-6"></i>
                    <span class="sidebar-text ml-3">Hotels</span>
                </a>
                <a href="{{ route('admin.flights.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.flights.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-plane w-6"></i>
                    <span class="sidebar-text ml-3">Flights</span>
                </a>
                <a href="{{ route('admin.activities.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.activities.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-running w-6"></i>
                    <span class="sidebar-text ml-3">Activities</span>
                </a>

                <div class="px-4 mt-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">Management</span>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.bookings.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-calendar-check w-6"></i>
                    <span class="sidebar-text ml-3">Bookings</span>
                </a>
                <a href="{{ route('admin.countries.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.countries.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-globe w-6"></i>
                    <span class="sidebar-text ml-3">Countries</span>
                </a>
                <a href="{{ route('admin.cities.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.cities.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-city w-6"></i>
                    <span class="sidebar-text ml-3">Cities</span>
                </a>

                <div class="px-4 mt-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">Blog & Content</span>
                </div>
                <a href="{{ route('admin.blogs.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.blogs.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-blog w-6"></i>
                    <span class="sidebar-text ml-3">Blogs</span>
                </a>
                <a href="{{ route('admin.blog-categories.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.blog-categories.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-folder w-6"></i>
                    <span class="sidebar-text ml-3">Blog Categories</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.testimonials.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-quote-right w-6"></i>
                    <span class="sidebar-text ml-3">Testimonials</span>
                </a>
                <a href="{{ route('admin.faq.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.faq.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-question-circle w-6"></i>
                    <span class="sidebar-text ml-3">FAQs</span>
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.gallery.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-images w-6"></i>
                    <span class="sidebar-text ml-3">Gallery</span>
                </a>

                <div class="px-4 mt-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">Communication</span>
                </div>
                <a href="{{ route('admin.messages.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.messages.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-envelope w-6"></i>
                    <span class="sidebar-text ml-3">Messages</span>
                </a>
                <a href="{{ route('admin.newsletter.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.newsletter.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-newspaper w-6"></i>
                    <span class="sidebar-text ml-3">Newsletter</span>
                </a>

                <div class="px-4 mt-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">CMS</span>
                </div>
                <a href="{{ route('admin.homepage.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.homepage.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-home w-6"></i>
                    <span class="sidebar-text ml-3">Homepage CMS</span>
                </a>
                <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.hero-slides.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-images w-6"></i>
                    <span class="sidebar-text ml-3">Hero Slides</span>
                </a>
                <a href="{{ route('admin.menus.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.menus.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-bars w-6"></i>
                    <span class="sidebar-text ml-3">Menus</span>
                </a>

                <div class="px-4 mt-4 mb-2">
                    <span class="sidebar-text text-xs font-semibold text-primary-300 uppercase tracking-wider">System</span>
                </div>
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.users.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-users w-6"></i>
                    <span class="sidebar-text ml-3">Users</span>
                </a>
                <a href="{{ route('admin.roles.index') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.roles.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-user-shield w-6"></i>
                    <span class="sidebar-text ml-3">Roles</span>
                </a>
                <a href="{{ route('admin.settings.general') }}" class="flex items-center px-4 py-3 text-primary-100 hover:bg-primary-700 {{ request()->routeIs('admin.settings.*') ? 'bg-primary-700' : '' }}">
                    <i class="fas fa-cog w-6"></i>
                    <span class="sidebar-text ml-3">Settings</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6">
                <button onclick="document.getElementById('sidebar').classList.toggle('collapsed')" class="text-gray-500 hover:text-primary-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <div class="flex items-center space-x-4">
                    <a href="/" target="_blank" class="text-gray-500 hover:text-primary-600">
                        <i class="fas fa-external-link-alt"></i> View Site
                    </a>
                    <div class="relative">
                        <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="flex items-center space-x-2 text-gray-700 hover:text-primary-600">
                            <img src="{{ auth()->user()->avatar_url }}" alt="" class="w-8 h-8 rounded-full">
                            <span class="text-sm font-medium">Admin</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('admin.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <a href="{{ route('admin.password.change') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-key mr-2"></i> Change Password
                            </a>
                            <hr class="my-1">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="px-6 py-4">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 0 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 0 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 0 1 1.697 1.697l-2.758 3.152 2.759 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                        </span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="px-6 py-4">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>
