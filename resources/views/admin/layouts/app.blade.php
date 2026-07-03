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
        [x-cloak] { display: none !important; }
        .sidebar { transition: width 0.3s ease; }
        .sidebar.collapsed { width: 70px; }
        .sidebar.collapsed .sidebar-text { display: none; }
        .sidebar.collapsed .logo-text { display: none; }
        .toast-enter { animation: toastSlideIn 0.3s ease-out; }
        .toast-exit { animation: toastSlideOut 0.3s ease-in forwards; }
        @keyframes toastSlideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes toastSlideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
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

            <!-- Toast Notifications -->
            @if(session('success') || session('error'))
            <div x-data="toast()" x-init="init()" class="fixed top-5 right-5 z-[9999] flex flex-col gap-3">
                @if(session('success'))
                <div x-show="show" x-transition:enter="toast-enter" x-transition:leave="toast-exit"
                     class="flex items-center gap-3 bg-[#0d9488] text-white px-5 py-4 rounded-2xl shadow-2xl min-w-[320px] max-w-[420px]">
                    <div class="flex-shrink-0 w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">Success</p>
                        <p class="text-sm text-white/90">{{ session('success') }}</p>
                    </div>
                    <button @click="close()" class="flex-shrink-0 text-white/70 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                @endif
                @if(session('error'))
                <div x-show="show" x-transition:enter="toast-enter" x-transition:leave="toast-exit"
                     class="flex items-center gap-3 bg-red-600 text-white px-5 py-4 rounded-2xl shadow-2xl min-w-[320px] max-w-[420px]">
                    <div class="flex-shrink-0 w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">Error</p>
                        <p class="text-sm text-white/90">{{ session('error') }}</p>
                    </div>
                    <button @click="close()" class="flex-shrink-0 text-white/70 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                @endif
            </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-data="deleteModal()" x-show="open" x-cloak
         class="fixed inset-0 z-[10000] flex items-center justify-center p-4"
         @keydown.escape.window="cancel()">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="cancel()"></div>
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 z-10">
            <div class="flex items-center justify-center w-14 h-14 mx-auto mb-4 bg-red-100 rounded-full">
                <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 text-center">Delete Confirmation</h3>
            <p class="mt-2 text-sm text-gray-500 text-center" x-text="message"></p>
            <div class="flex gap-3 mt-6">
                <button @click="cancel()" class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">Cancel</button>
                <button @click="confirm()" class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-red-600 rounded-xl hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
    <script>
        function toast() {
            return {
                show: false,
                init() {
                    this.show = true;
                    setTimeout(() => { this.close(); }, 4000);
                },
                close() {
                    this.show = false;
                }
            }
        }
        let __deleteForm = null;
        let __deleteMsg = '';
        function showDeleteModal(form, msg) {
            __deleteForm = form;
            __deleteMsg = msg || 'Are you sure you want to delete this? This action cannot be undone.';
            window.dispatchEvent(new CustomEvent('open-delete-modal'));
        }
        function deleteModal() {
            return {
                open: false,
                form: null,
                message: '',
                init() {
                    window.addEventListener('open-delete-modal', () => {
                        this.form = __deleteForm;
                        this.message = __deleteMsg;
                        this.open = true;
                    });
                },
                confirm() {
                    this.open = false;
                    if (this.form) this.form.submit();
                },
                cancel() {
                    this.open = false;
                    this.form = null;
                }
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
