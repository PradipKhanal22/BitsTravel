<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Country;
use App\Models\City;
use App\Models\Destination;
use App\Models\TourCategory;
use App\Models\Tour;
use App\Models\Package;
use App\Models\Hotel;
use App\Models\Flight;
use App\Models\Activity;
use App\Models\VisaService;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Testimonial;
use App\Models\BlogCategory;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Subscriber;
use App\Models\Setting;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\HeroSlide;
use App\Models\HomepageSection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRoles();
        $this->seedPermissions();
        $this->seedUsers();
        $this->seedCountries();
        $this->seedCities();
        $this->seedDestinations();
        $this->seedTourCategories();
        $this->seedTours();
        $this->seedPackages();
        $this->seedHotels();
        $this->seedFlights();
        $this->seedActivities();
        $this->seedVisaServices();
        $this->seedTestimonials();
        $this->seedBlogCategories();
        $this->seedBlogs();
        $this->seedFaqs();
        $this->seedSubscribers();
        $this->seedSettings();
        $this->seedMenus();
        $this->seedHeroSlides();
        $this->seedHomepageSections();
        $this->seedCustomers();
        $this->seedBookings();
    }

    private function seedRoles(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Full access to all features'],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Admin access to manage content'],
            ['name' => 'Editor', 'slug' => 'editor', 'description' => 'Can edit content'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }

    private function seedPermissions(): void
    {
        $modules = ['tours', 'packages', 'destinations', 'hotels', 'flights', 'activities', 'bookings', 'blogs', 'users', 'settings', 'testimonials', 'faqs', 'gallery', 'menus'];
        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::create([
                    'name' => ucfirst($action) . ' ' . ucfirst($module),
                    'slug' => "{$module}.{$action}",
                    'module' => $module,
                ]);
            }
        }

        $adminRole = Role::where('slug', 'admin')->first();
        $editorRole = Role::where('slug', 'editor')->first();
        $superAdminRole = Role::where('slug', 'super-admin')->first();

        $adminPermissions = Permission::where('module', '!=', 'settings')->get();
        $editorPermissions = Permission::whereIn('module', ['tours', 'packages', 'blogs', 'testimonials', 'faqs', 'gallery'])->where('slug', 'like', '%.view%')->get()
            ->merge(Permission::whereIn('module', ['tours', 'packages', 'blogs', 'testimonials', 'faqs', 'gallery'])->where('slug', 'like', '%.create%')->get())
            ->merge(Permission::whereIn('module', ['tours', 'packages', 'blogs', 'testimonials', 'faqs', 'gallery'])->where('slug', 'like', '%.edit%')->get());

        $superAdminRole->permissions()->attach(Permission::all());
        $adminRole->permissions()->attach($adminPermissions);
        $editorRole->permissions()->attach($editorPermissions);
    }

    private function seedUsers(): void
    {
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();
        $editorRole = Role::where('slug', 'editor')->first();

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@bitstravel.com',
            'password' => Hash::make('password'),
            'role_id' => $superAdminRole->id,
            'email_verified_at' => now(),
            'status' => 'active',
        ])->roles()->attach($superAdminRole);

        User::create([
            'name' => 'Admin User',
            'email' => 'admin2@bitstravel.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
            'status' => 'active',
        ])->roles()->attach($adminRole);

        User::create([
            'name' => 'Editor User',
            'email' => 'editor@bitstravel.com',
            'password' => Hash::make('password'),
            'role_id' => $editorRole->id,
            'email_verified_at' => now(),
            'status' => 'active',
        ])->roles()->attach($editorRole);

        // Test user
        $user = User::first();
        if ($user) {
            $user->update([
                'name' => 'Test User',
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'status' => 'active',
            ]);
            $user->roles()->attach($adminRole);
        }
    }

    private function seedCountries(): void
    {
        $countries = [
            ['name' => 'Nepal', 'iso_code' => 'NP', 'phone_code' => '+977', 'currency' => 'NPR'],
            ['name' => 'Thailand', 'iso_code' => 'TH', 'phone_code' => '+66', 'currency' => 'THB'],
            ['name' => 'India', 'iso_code' => 'IN', 'phone_code' => '+91', 'currency' => 'INR'],
            ['name' => 'Maldives', 'iso_code' => 'MV', 'phone_code' => '+960', 'currency' => 'MVR'],
            ['name' => 'Sri Lanka', 'iso_code' => 'LK', 'phone_code' => '+94', 'currency' => 'LKR'],
            ['name' => 'Bhutan', 'iso_code' => 'BT', 'phone_code' => '+975', 'currency' => 'BTN'],
            ['name' => 'Japan', 'iso_code' => 'JP', 'phone_code' => '+81', 'currency' => 'JPY'],
            ['name' => 'United Arab Emirates', 'iso_code' => 'AE', 'phone_code' => '+971', 'currency' => 'AED'],
            ['name' => 'Turkey', 'iso_code' => 'TR', 'phone_code' => '+90', 'currency' => 'TRY'],
            ['name' => 'Indonesia', 'iso_code' => 'ID', 'phone_code' => '+62', 'currency' => 'IDR'],
        ];

        foreach ($countries as $country) {
            Country::create([...$country, 'slug' => Str::slug($country['name'])]);
        }
    }

    private function seedCities(): void
    {
        $cities = [
            ['country_id' => 1, 'name' => 'Kathmandu'],
            ['country_id' => 1, 'name' => 'Pokhara'],
            ['country_id' => 2, 'name' => 'Bangkok'],
            ['country_id' => 2, 'name' => 'Phuket'],
            ['country_id' => 2, 'name' => 'Chiang Mai'],
            ['country_id' => 3, 'name' => 'Delhi'],
            ['country_id' => 3, 'name' => 'Mumbai'],
            ['country_id' => 3, 'name' => 'Jaipur'],
            ['country_id' => 4, 'name' => 'Malé'],
            ['country_id' => 7, 'name' => 'Tokyo'],
            ['country_id' => 7, 'name' => 'Kyoto'],
            ['country_id' => 8, 'name' => 'Dubai'],
            ['country_id' => 8, 'name' => 'Abu Dhabi'],
            ['country_id' => 9, 'name' => 'Istanbul'],
            ['country_id' => 9, 'name' => 'Antalya'],
        ];

        foreach ($cities as $city) {
            City::create([...$city, 'slug' => Str::slug($city['name'])]);
        }
    }

    private function seedDestinations(): void
    {
        $destinations = [
            [
                'country_id' => 1, 'name' => 'Everest Base Camp Trek',
                'short_description' => 'Trek to the foot of the world\'s highest mountain',
                'description' => 'The Everest Base Camp trek is one of the most iconic treks in the world. Starting from Lukla, you\'ll pass through Sherpa villages, ancient monasteries, and breathtaking mountain scenery before reaching the base camp of Mount Everest at 5,364 meters.',
                'highlights' => ['Everest Base Camp', 'Kala Patthar', 'Namche Bazaar', 'Tengboche Monastery'],
                'weather' => 'Alpine', 'best_time' => 'March-May, September-November',
            ],
            [
                'country_id' => 2, 'name' => 'Phi Phi Islands',
                'short_description' => 'Stunning limestone cliffs and crystal clear waters',
                'description' => 'The Phi Phi Islands are a group of islands in the Andaman Sea. Maya Bay, made famous by the movie "The Beach", is the most visited spot. The islands offer world-class snorkeling and diving.',
                'highlights' => ['Maya Bay', 'Pileh Lagoon', 'Snorkeling', 'Island Hopping'],
                'weather' => 'Tropical', 'best_time' => 'November-April',
            ],
            [
                'country_id' => 3, 'name' => 'Golden Triangle',
                'short_description' => 'Explore Delhi, Agra, and Jaipur',
                'description' => 'The Golden Triangle is a tourist circuit connecting Delhi, Agra, and Jaipur. It covers India\'s most famous heritage sites including the Taj Mahal, Red Fort, and Hawa Mahal.',
                'highlights' => ['Taj Mahal', 'Red Fort', 'Hawa Mahal', 'Qutub Minar'],
                'weather' => 'Semi-arid', 'best_time' => 'October-March',
            ],
            [
                'country_id' => 4, 'name' => 'Maldives Paradise',
                'short_description' => 'Luxury overwater villas and pristine beaches',
                'description' => 'The Maldives is a tropical paradise in the Indian Ocean. Known for its crystal clear waters, vibrant coral reefs, and luxurious overwater bungalows, it\'s the ultimate beach destination.',
                'highlights' => ['Overwater Villas', 'Snorkeling', 'Dolphin Watching', 'Spa Retreats'],
                'weather' => 'Tropical', 'best_time' => 'November-April',
            ],
            [
                'country_id' => 7, 'name' => 'Kyoto Temples',
                'short_description' => 'Ancient temples and traditional Japanese culture',
                'description' => 'Kyoto is the cultural heart of Japan, home to over 2,000 temples and shrines. Experience traditional tea ceremonies, geisha districts, and stunning bamboo forests.',
                'highlights' => ['Fushimi Inari Shrine', 'Bamboo Grove', 'Kinkaku-ji', 'Geisha District'],
                'weather' => 'Humid subtropical', 'best_time' => 'March-May, October-November',
            ],
            [
                'country_id' => 8, 'name' => 'Dubai City',
                'short_description' => 'Modern marvels and desert adventures',
                'description' => 'Dubai is a city of superlatives - home to the world\'s tallest building, largest mall, and most luxurious hotels. Experience desert safaris, gold souks, and futuristic architecture.',
                'highlights' => ['Burj Khalifa', 'Palm Jumeirah', 'Desert Safari', 'Gold Souk'],
                'weather' => 'Desert', 'best_time' => 'November-March',
            ],
            [
                'country_id' => 9, 'name' => 'Cappadocia',
                'short_description' => 'Fairy chimneys and hot air balloon rides',
                'description' => 'Cappadocia is famous for its unique rock formations, underground cities, and hot air balloon rides at sunrise. It\'s one of the most Instagram-worthy destinations in the world.',
                'highlights' => ['Hot Air Balloon Ride', 'Fairy Chimneys', 'Underground Cities', 'Göreme Open Air Museum'],
                'weather' => 'Continental', 'best_time' => 'April-June, September-November',
            ],
            [
                'country_id' => 10, 'name' => 'Bali Beaches',
                'short_description' => 'Rice terraces, temples, and stunning beaches',
                'description' => 'Bali is an island of the gods, known for its rice terraces, ancient temples, and beautiful beaches. From surfing in Uluwatu to yoga in Ubud, Bali offers something for everyone.',
                'highlights' => ['Uluwatu Temple', 'Rice Terraces', 'Ubud Art Market', 'Seminyak Beach'],
                'weather' => 'Tropical', 'best_time' => 'April-October',
            ],
        ];

        foreach ($destinations as $data) {
            $data['slug'] = Str::slug($data['name']);
            $data['featured'] = true;
            Destination::create($data);
        }
    }

    private function seedTourCategories(): void
    {
        $categories = [
            ['name' => 'Adventure Tours', 'icon' => 'compass', 'description' => 'Thrilling adventures for the bold explorer'],
            ['name' => 'Cultural Tours', 'icon' => 'landmark', 'description' => 'Immerse yourself in local culture and traditions'],
            ['name' => 'Beach Tours', 'icon' => 'umbrella-beach', 'description' => 'Relax on pristine beaches'],
            ['name' => 'Wildlife Tours', 'icon' => 'paw', 'description' => 'Encounter exotic wildlife'],
            ['name' => 'Mountain Trekking', 'icon' => 'mountain', 'description' => 'Trek through majestic mountains'],
            ['name' => 'Luxury Tours', 'icon' => 'gem', 'description' => 'Premium experiences with luxury accommodations'],
        ];

        foreach ($categories as $index => $category) {
            TourCategory::create([...$category, 'slug' => Str::slug($category['name']), 'sort_order' => $index]);
        }
    }

    private function seedTours(): void
    {
        $tours = [
            [
                'category_id' => 5, 'destination_id' => 1, 'title' => 'Everest Base Camp Trek - 14 Days',
                'duration_days' => 14, 'duration_nights' => 13, 'group_size' => 12,
                'difficulty' => 'challenging', 'language' => 'English', 'price' => 1499, 'sale_price' => 1299,
                'overview' => 'The ultimate trek to the base camp of the world\'s highest mountain.',
                'itinerary' => ['Day 1: Fly to Lukla, trek to Phakding', 'Day 2: Trek to Namche Bazaar', 'Day 3: Acclimatization in Namche', 'Day 4: Trek to Tengboche', 'Day 5-7: Trek to Gorak Shep', 'Day 8: Visit Everest Base Camp', 'Day 9-13: Trek back to Lukla', 'Day 14: Fly back to Kathmandu'],
                'includes' => ['Airport transfers', 'Domestic flights', 'Accommodation', 'Meals during trek', 'Guide and porters', 'Permits'],
                'excludes' => ['International flights', 'Travel insurance', 'Personal expenses', 'Tips'],
                'featured' => true,
            ],
            [
                'category_id' => 1, 'destination_id' => 7, 'title' => 'Cappadocia Balloon Adventure - 5 Days',
                'duration_days' => 5, 'duration_nights' => 4, 'group_size' => 8,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 899, 'sale_price' => 799,
                'overview' => 'Experience the magic of Cappadocia with a hot air balloon ride at sunrise.',
                'itinerary' => ['Day 1: Arrival in Cappadocia', 'Day 2: Hot Air Balloon Ride & Fairy Chimneys', 'Day 3: Underground Cities', 'Day 4: Valleys Hiking', 'Day 5: Departure'],
                'includes' => ['Hotel accommodation', 'Hot air balloon ride', 'Tours', 'Breakfast'],
                'excludes' => ['Flights', 'Lunch & Dinner', 'Travel insurance'],
                'featured' => true,
            ],
            [
                'category_id' => 3, 'destination_id' => 2, 'title' => 'Phi Phi Island Hopping - 3 Days',
                'duration_days' => 3, 'duration_nights' => 2, 'group_size' => 15,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 299,
                'overview' => 'Explore the stunning Phi Phi Islands with snorkeling and beach hopping.',
                'itinerary' => ['Day 1: Transfer to Phi Phi', 'Day 2: Island Hopping Tour', 'Day 3: Return to Phuket'],
                'includes' => ['Ferry transfer', 'Hotel', 'Island hopping tour', 'Snorkeling gear'],
                'excludes' => ['Flights', 'Meals', 'Travel insurance'],
                'featured' => true,
            ],
            [
                'category_id' => 4, 'destination_id' => 4, 'title' => 'Maldives Luxury Escape - 7 Days',
                'duration_days' => 7, 'duration_nights' => 6, 'group_size' => 2,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 3499, 'sale_price' => 2999,
                'overview' => 'Ultimate luxury getaway in an overwater villa.',
                'itinerary' => ['Day 1: Arrive in Maldives', 'Day 2-5: Free days for relaxation', 'Day 6: Sunset Dolphin Cruise', 'Day 7: Departure'],
                'includes' => ['Overwater villa', 'All meals', 'Snorkeling', 'Spa treatment', 'Airport transfers'],
                'excludes' => ['International flights', 'Travel insurance', 'Additional activities'],
                'featured' => true,
            ],
            [
                'category_id' => 2, 'destination_id' => 3, 'title' => 'Golden Triangle Tour - 6 Days',
                'duration_days' => 6, 'duration_nights' => 5, 'group_size' => 10,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 699,
                'overview' => 'Explore Delhi, Agra, and Jaipur - India\'s most famous circuit.',
                'itinerary' => ['Day 1-2: Delhi sightseeing', 'Day 3-4: Agra & Taj Mahal', 'Day 5: Jaipur', 'Day 6: Departure'],
                'includes' => ['Hotel', 'Transportation', 'Guide', 'Breakfast', 'Entrance fees'],
                'excludes' => ['Flights', 'Lunch & Dinner', 'Travel insurance'],
                'featured' => true,
            ],
            [
                'category_id' => 2, 'destination_id' => 5, 'title' => 'Kyoto Cultural Experience - 4 Days',
                'duration_days' => 4, 'duration_nights' => 3, 'group_size' => 8,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 1199,
                'overview' => 'Immerse yourself in Japanese culture with temple visits and tea ceremonies.',
                'itinerary' => ['Day 1: Arrival & Gion District', 'Day 2: Temples & Bamboo Grove', 'Day 3: Tea Ceremony & Arashiyama', 'Day 4: Departure'],
                'includes' => ['Ryokan stay', 'Tea ceremony', 'Temple entries', 'Guide'],
                'excludes' => ['Flights', 'Meals', 'Travel insurance'],
                'featured' => false,
            ],
            [
                'category_id' => 1, 'destination_id' => 6, 'title' => 'Dubai Desert Safari - 4 Days',
                'duration_days' => 4, 'duration_nights' => 3, 'group_size' => 10,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 999,
                'overview' => 'Experience Dubai\'s desert adventures and modern marvels.',
                'itinerary' => ['Day 1: Arrival & Dubai Mall', 'Day 2: Desert Safari', 'Day 3: City Tour & Burj Khalifa', 'Day 4: Departure'],
                'includes' => ['Hotel', 'Desert Safari', 'City tour', 'Burj Khalifa ticket', 'Breakfast'],
                'excludes' => ['Flights', 'Lunch & Dinner', 'Travel insurance'],
                'featured' => false,
            ],
            [
                'category_id' => 3, 'destination_id' => 8, 'title' => 'Bali Beach & Culture - 5 Days',
                'duration_days' => 5, 'duration_nights' => 4, 'group_size' => 12,
                'difficulty' => 'easy', 'language' => 'English', 'price' => 599,
                'overview' => 'Experience the best of Bali with beaches, temples, and rice terraces.',
                'itinerary' => ['Day 1: Arrival & Seminyak', 'Day 2: Uluwatu Temple & Kecak Dance', 'Day 3: Ubud & Rice Terraces', 'Day 4: Tanah Lot & Beach Day', 'Day 5: Departure'],
                'includes' => ['Hotel', 'Transportation', 'Tours', 'Breakfast'],
                'excludes' => ['Flights', 'Lunch & Dinner', 'Travel insurance'],
                'featured' => true,
            ],
        ];

        foreach ($tours as $data) {
            $data['slug'] = Str::slug($data['title']);
            $data['status'] = true;
            Tour::create($data);
        }
    }

    private function seedPackages(): void
    {
        $packages = [
            [
                'destination_id' => 1, 'title' => 'Nepal Highlights Tour - 8 Days',
                'duration_days' => 8, 'duration_nights' => 7,
                'hotel' => '4-Star Hotels', 'meals' => 'Breakfast & Dinner', 'transportation' => 'Private Vehicle',
                'description' => 'Experience the best of Nepal with Kathmandu, Pokhara, and Chitwan.',
                'price' => 1199, 'sale_price' => 999,
                'itinerary' => ['Day 1-3: Kathmandu Valley', 'Day 4-5: Pokhara', 'Day 6-7: Chitwan National Park', 'Day 8: Departure'],
                'includes' => ['Hotel', 'Meals', 'Transportation', 'Guide', 'Entrance fees'],
                'excludes' => ['Flights', 'Travel insurance', 'Personal expenses'],
                'featured' => true,
            ],
            [
                'destination_id' => 3, 'title' => 'Thailand Beach Paradise - 6 Days',
                'duration_days' => 6, 'duration_nights' => 5,
                'hotel' => '5-Star Beach Resort', 'meals' => 'Breakfast', 'transportation' => 'Private Van',
                'description' => 'Relax on Thailand\'s most beautiful beaches with luxury accommodation.',
                'price' => 1599, 'sale_price' => 1399,
                'itinerary' => ['Day 1-2: Phuket', 'Day 3-4: Krabi', 'Day 5-6: Koh Phi Phi'],
                'includes' => ['Resort', 'Breakfast', 'Island hopping', 'Airport transfers'],
                'excludes' => ['Flights', 'Lunch & Dinner', 'Travel insurance'],
                'featured' => true,
            ],
            [
                'destination_id' => 4, 'title' => 'Maldives Honeymoon Package - 5 Days',
                'duration_days' => 5, 'duration_nights' => 4,
                'hotel' => 'Overwater Villa', 'meals' => 'All Inclusive', 'transportation' => 'Speedboat Transfer',
                'description' => 'Romantic getaway in a luxury overwater villa.',
                'price' => 4999, 'sale_price' => 4499,
                'itinerary' => ['Day 1-4: Resort stay', 'Day 5: Departure'],
                'includes' => ['Overwater villa', 'All meals', 'Snorkeling', 'Couples spa', 'Sunset cruise'],
                'excludes' => ['Flights', 'Travel insurance'],
                'featured' => true,
            ],
            [
                'destination_id' => 7, 'title' => 'Dubai Luxury Experience - 5 Days',
                'duration_days' => 5, 'duration_nights' => 4,
                'hotel' => '5-Star Hotel', 'meals' => 'Breakfast', 'transportation' => 'Private Car',
                'description' => 'Experience Dubai\'s luxury with Burj Khalifa and desert safari.',
                'price' => 2499, 'sale_price' => 2199,
                'itinerary' => ['Day 1: Arrival', 'Day 2: City Tour & Burj Khalifa', 'Day 3: Desert Safari', 'Day 4: Shopping', 'Day 5: Departure'],
                'includes' => ['Hotel', 'Breakfast', 'Tours', 'Burj Khalifa ticket'],
                'excludes' => ['Flights', 'Lunch & Dinner', 'Travel insurance'],
                'featured' => false,
            ],
        ];

        foreach ($packages as $data) {
            $data['slug'] = Str::slug($data['title']);
            $data['status'] = true;
            Package::create($data);
        }
    }

    private function seedHotels(): void
    {
        $hotels = [
            ['destination_id' => 1, 'name' => 'Sheraton Kathmandu', 'stars' => 5, 'amenities' => ['Pool', 'Spa', 'Restaurant', 'Gym', 'Free WiFi'], 'price_from' => 150],
            ['destination_id' => 1, 'name' => 'Hotel Yak & Yeti', 'stars' => 5, 'amenities' => ['Pool', 'Spa', 'Restaurant', 'Bar', 'Free WiFi'], 'price_from' => 180],
            ['destination_id' => 2, 'name' => 'The Nai Harn', 'stars' => 5, 'amenities' => ['Pool', 'Beach Access', 'Spa', 'Restaurant'], 'price_from' => 250],
            ['destination_id' => 3, 'name' => 'Anantara Riverside', 'stars' => 5, 'amenities' => ['Pool', 'Spa', 'Restaurant', 'River View'], 'price_from' => 200],
            ['destination_id' => 4, 'name' => 'Soneva Fushi', 'stars' => 5, 'amenities' => ['Overwater Villa', 'Spa', 'Restaurant', 'Diving'], 'price_from' => 1500],
            ['destination_id' => 5, 'name' => 'Aman Tokyo', 'stars' => 5, 'amenities' => ['Spa', 'Restaurant', 'City View', 'Free WiFi'], 'price_from' => 500],
            ['destination_id' => 6, 'name' => 'Burj Al Arab', 'stars' => 5, 'amenities' => ['Pool', 'Spa', 'Restaurant', 'Beach', 'Helipad'], 'price_from' => 2000],
            ['destination_id' => 7, 'name' => 'Museum Hotel', 'stars' => 5, 'amenities' => ['Pool', 'Spa', 'Restaurant', 'Balloon Tours'], 'price_from' => 300],
            ['destination_id' => 8, 'name' => 'COMO Uma Ubud', 'stars' => 5, 'amenities' => ['Pool', 'Spa', 'Restaurant', 'Yoga'], 'price_from' => 350],
        ];

        foreach ($hotels as $hotel) {
            Hotel::create([...$hotel, 'slug' => Str::slug($hotel['name']), 'status' => true, 'featured' => true]);
        }
    }

    private function seedFlights(): void
    {
        $flights = [
            ['airline' => 'Nepal Airlines', 'flight_number' => 'RA-201', 'departure_city' => 'Kathmandu', 'arrival_city' => 'Lukla', 'departure_time' => now()->addDays(1)->setTime(6, 30), 'arrival_time' => now()->addDays(1)->setTime(7, 30), 'duration_minutes' => 60, 'baggage' => '10kg', 'price' => 180, 'class_type' => 'economy'],
            ['airline' => 'Thai Airways', 'flight_number' => 'TG-415', 'departure_city' => 'Bangkok', 'arrival_city' => 'Phuket', 'departure_time' => now()->addDays(1)->setTime(8, 0), 'arrival_time' => now()->addDays(1)->setTime(9, 25), 'duration_minutes' => 85, 'baggage' => '20kg', 'price' => 120, 'class_type' => 'economy'],
            ['airline' => 'Emirates', 'flight_number' => 'EK-432', 'departure_city' => 'Dubai', 'arrival_city' => 'Maldives', 'departure_time' => now()->addDays(1)->setTime(9, 30), 'arrival_time' => now()->addDays(1)->setTime(13, 45), 'duration_minutes' => 255, 'baggage' => '30kg', 'price' => 450, 'class_type' => 'economy'],
            ['airline' => 'Japan Airlines', 'flight_number' => 'JL-44', 'departure_city' => 'Tokyo', 'arrival_city' => 'Kyoto', 'departure_time' => now()->addDays(1)->setTime(7, 0), 'arrival_time' => now()->addDays(1)->setTime(8, 15), 'duration_minutes' => 75, 'baggage' => '23kg', 'price' => 250, 'class_type' => 'economy'],
            ['airline' => 'Air India', 'flight_number' => 'AI-302', 'departure_city' => 'Delhi', 'arrival_city' => 'Mumbai', 'departure_time' => now()->addDays(1)->setTime(6, 0), 'arrival_time' => now()->addDays(1)->setTime(8, 20), 'duration_minutes' => 140, 'baggage' => '25kg', 'price' => 150, 'class_type' => 'economy'],
            ['airline' => 'Emirates', 'flight_number' => 'EK-510', 'departure_city' => 'Dubai', 'arrival_city' => 'Istanbul', 'departure_time' => now()->addDays(1)->setTime(10, 30), 'arrival_time' => now()->addDays(1)->setTime(14, 45), 'duration_minutes' => 255, 'baggage' => '30kg', 'price' => 380, 'class_type' => 'economy'],
        ];

        foreach ($flights as $flight) {
            Flight::create([...$flight, 'status' => true, 'seats_available' => rand(50, 200)]);
        }
    }

    private function seedActivities(): void
    {
        $activities = [
            ['destination_id' => 1, 'title' => 'Paragliding in Pokhara', 'duration' => '30 minutes', 'price' => 120, 'description' => 'Soar above Phewa Lake with stunning mountain views.'],
            ['destination_id' => 1, 'title' => 'Bungee Jumping', 'duration' => '15 minutes', 'price' => 95, 'description' => 'Experience the ultimate adrenaline rush with a 160m drop.'],
            ['destination_id' => 2, 'title' => 'Scuba Diving', 'duration' => '3 hours', 'price' => 85, 'description' => 'Explore the underwater world of the Andaman Sea.'],
            ['destination_id' => 2, 'title' => 'Thai Cooking Class', 'duration' => '4 hours', 'price' => 45, 'description' => 'Learn to cook authentic Thai dishes.'],
            ['destination_id' => 3, 'title' => 'Taj Mahal Sunrise Tour', 'duration' => '4 hours', 'price' => 35, 'description' => 'Witness the breathtaking sunrise at the Taj Mahal.'],
            ['destination_id' => 5, 'title' => 'Tea Ceremony', 'duration' => '1 hour', 'price' => 65, 'description' => 'Experience the traditional Japanese tea ceremony.'],
            ['destination_id' => 6, 'title' => 'Desert Safari', 'duration' => '6 hours', 'price' => 150, 'description' => 'Experience dune bashing, camel riding, and BBQ dinner.'],
            ['destination_id' => 7, 'title' => 'Hot Air Balloon Ride', 'duration' => '1 hour', 'price' => 250, 'description' => 'Float above Cappadocia\'s fairy chimneys at sunrise.'],
            ['destination_id' => 8, 'title' => 'Surfing Lesson', 'duration' => '2 hours', 'price' => 45, 'description' => 'Learn to surf in Bali\'s famous waves.'],
        ];

        foreach ($activities as $activity) {
            Activity::create([...$activity, 'slug' => Str::slug($activity['title']), 'status' => true]);
        }
    }

    private function seedVisaServices(): void
    {
        $visas = [
            ['country_id' => 3, 'visa_type' => 'Tourist Visa', 'description' => 'Tourist visa for India', 'requirements' => ['Valid passport', 'Passport size photos', 'Online application form', 'Hotel booking'], 'processing_time' => '5-7 business days', 'fees' => 50],
            ['country_id' => 7, 'visa_type' => 'Tourist Visa', 'description' => 'Tourist visa for Japan', 'requirements' => ['Valid passport', 'Flight itinerary', 'Hotel booking', 'Bank statements'], 'processing_time' => '7-10 business days', 'fees' => 30],
            ['country_id' => 8, 'visa_type' => 'Tourist Visa', 'description' => 'Tourist visa for UAE', 'requirements' => ['Valid passport', 'Passport size photos', 'Hotel booking'], 'processing_time' => '3-5 business days', 'fees' => 75],
            ['country_id' => 9, 'visa_type' => 'Tourist Visa', 'description' => 'e-Visa for Turkey', 'requirements' => ['Valid passport', 'Online application'], 'processing_time' => '1-3 business days', 'fees' => 50],
        ];

        foreach ($visas as $visa) {
            VisaService::create([...$visa, 'status' => true]);
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            ['name' => 'Sarah Johnson', 'designation' => 'Travel Enthusiast', 'review' => 'Amazing experience! The Everest Base Camp trek was perfectly organized. Our guide was knowledgeable and friendly. Highly recommend BitsTravel!', 'rating' => 5, 'featured' => true],
            ['name' => 'Michael Chen', 'designation' => 'Adventure Seeker', 'review' => 'The Cappadocia balloon ride was a dream come true. Everything was arranged perfectly from start to finish.', 'rating' => 5, 'featured' => true],
            ['name' => 'Emma Williams', 'designation' => 'Honeymooner', 'review' => 'Our Maldives trip was absolutely perfect. The overwater villa was stunning and the service was impeccable.', 'rating' => 5, 'featured' => true],
            ['name' => 'David Rodriguez', 'designation' => 'Family Traveler', 'review' => 'Took my family to Bali through BitsTravel. The kids loved it! The itinerary was well planned and kid-friendly.', 'rating' => 4, 'featured' => true],
            ['name' => 'Lisa Anderson', 'designation' => 'Solo Traveler', 'review' => 'As a solo female traveler, I felt safe and well taken care of throughout my trip to Nepal. Thank you BitsTravel!', 'rating' => 5, 'featured' => true],
            ['name' => 'James Thompson', 'designation' => 'Photographer', 'review' => 'The golden triangle tour was a photographer\'s paradise. Every location offered incredible shots.', 'rating' => 4, 'featured' => true],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create([...$testimonial, 'status' => true]);
        }
    }

    private function seedBlogCategories(): void
    {
        $categories = [
            ['name' => 'Travel Tips', 'description' => 'Helpful tips for travelers'],
            ['name' => 'Destination Guides', 'description' => 'Comprehensive guides to destinations'],
            ['name' => 'Adventure Stories', 'description' => 'Exciting adventure narratives'],
            ['name' => 'Food & Culture', 'description' => 'Exploring local cuisines and traditions'],
            ['name' => 'Budget Travel', 'description' => 'Tips for traveling on a budget'],
        ];

        foreach ($categories as $category) {
            BlogCategory::create([...$category, 'slug' => Str::slug($category['name'])]);
        }
    }

    private function seedBlogs(): void
    {
        $authorId = User::first()->id;

        $blogs = [
            [
                'category_id' => 1, 'title' => '10 Essential Packing Tips for Trekking in Nepal',
                'content' => '<p>Trekking in Nepal requires careful preparation. Here are 10 essential packing tips to ensure a comfortable and safe journey through the Himalayas.</p><p>1. Layer Your Clothing - The weather in the mountains can change rapidly. Pack moisture-wicking base layers, insulating mid-layers, and a waterproof outer shell.</p><p>2. Invest in Good Boots - Your feet are your most important asset on the trail. Break in your boots before the trek.</p>',
                'excerpt' => 'Essential packing tips for trekking in Nepal\'s beautiful mountains.',
                'tags' => ['trekking', 'nepal', 'packing', 'tips'], 'featured' => true, 'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => 2, 'title' => 'Ultimate Guide to Phi Phi Islands',
                'content' => '<p>The Phi Phi Islands are one of Thailand\'s most spectacular destinations. This guide covers everything you need to know about visiting these stunning islands.</p><p>From the famous Maya Bay to the hidden lagoons, we\'ll help you plan the perfect island-hopping adventure.</p>',
                'excerpt' => 'Everything you need to know about visiting the Phi Phi Islands.',
                'tags' => ['thailand', 'phi-phi', 'islands', 'beach'], 'featured' => true, 'published_at' => now()->subDays(3),
            ],
            [
                'category_id' => 3, 'title' => 'My Experience Paragliding in Pokhara',
                'content' => '<p>Flying above Phewa Lake with the Annapurna range as my backdrop was one of the most exhilarating experiences of my life. Here\'s my story of paragliding in Pokhara.</p>',
                'excerpt' => 'An unforgettable paragliding experience in Pokhara, Nepal.',
                'tags' => ['adventure', 'nepal', 'paragliding', 'pokhara'], 'featured' => false, 'published_at' => now()->subDays(7),
            ],
            [
                'category_id' => 4, 'title' => 'Street Food Adventures in Bangkok',
                'content' => '<p>Bangkok\'s street food scene is legendary. From pad thai to mango sticky rice, here\'s a guide to the best street food in Bangkok.</p>',
                'excerpt' => 'Discover the best street food in Bangkok.',
                'tags' => ['thailand', 'bangkok', 'food', 'street-food'], 'featured' => false, 'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($blogs as $blog) {
            $blog['slug'] = Str::slug($blog['title']);
            $blog['author_id'] = $authorId;
            $blog['status'] = true;
            Blog::create($blog);
        }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            ['question' => 'How do I book a tour?', 'answer' => 'You can book a tour by selecting your desired tour and clicking the "Book Now" button. Fill in your details and our team will confirm your booking within 24 hours.', 'category' => 'Booking', 'sort_order' => 1],
            ['question' => 'What payment methods do you accept?', 'answer' => 'We accept credit/debit cards, bank transfers, and PayPal. For some destinations, we also accept cash on arrival.', 'category' => 'Payment', 'sort_order' => 2],
            ['question' => 'Can I cancel or modify my booking?', 'answer' => 'Yes, you can cancel or modify your booking up to 48 hours before the tour start date. Please check our cancellation policy for more details.', 'category' => 'Booking', 'sort_order' => 3],
            ['question' => 'Do you provide travel insurance?', 'answer' => 'We highly recommend purchasing travel insurance. While we don\'t provide insurance directly, we can help you find the right coverage for your trip.', 'category' => 'General', 'sort_order' => 4],
            ['question' => 'What is included in the tour price?', 'answer' => 'Tour inclusions vary by package. Generally, they include accommodation, transportation, guide services, and some meals. Check the specific tour page for detailed inclusions.', 'category' => 'General', 'sort_order' => 5],
            ['question' => 'Do I need a visa for my destination?', 'answer' => 'Visa requirements vary by country and your nationality. We recommend checking with the embassy or use our visa service page for assistance.', 'category' => 'Travel', 'sort_order' => 6],
            ['question' => 'Are your tours suitable for families?', 'answer' => 'Yes! We offer family-friendly tours with activities suitable for all ages. Contact us for recommendations based on your children\'s ages.', 'category' => 'General', 'sort_order' => 7],
            ['question' => 'What should I pack for a trek?', 'answer' => 'Packing depends on the trek and season. Generally, bring layered clothing, good hiking boots, sunscreen, and a daypack. Check our blog for detailed packing lists.', 'category' => 'Travel', 'sort_order' => 8],
        ];

        foreach ($faqs as $faq) {
            Faq::create([...$faq, 'status' => true]);
        }
    }

    private function seedSubscribers(): void
    {
        $subscribers = [
            ['email' => 'john@example.com', 'name' => 'John Doe'],
            ['email' => 'jane@example.com', 'name' => 'Jane Smith'],
            ['email' => 'travel@example.com', 'name' => 'Travel Lover'],
        ];

        foreach ($subscribers as $subscriber) {
            Subscriber::create([...$subscriber, 'status' => true]);
        }
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'BitsTravel', 'group' => 'company'],
            ['key' => 'company_tagline', 'value' => 'Your Trusted Travel Partner', 'group' => 'company'],
            ['key' => 'company_email', 'value' => 'info@bitstravel.com', 'group' => 'company'],
            ['key' => 'company_phone', 'value' => '+1 234 567 890', 'group' => 'company'],
            ['key' => 'company_address', 'value' => '123 Travel Street, Adventure City, AC 12345', 'group' => 'company'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/bitstravel', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/bitstravel', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/bitstravel', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/bitstravel', 'group' => 'social'],
            ['key' => 'seo_meta_title', 'value' => 'BitsTravel - Travel & Tour Booking', 'group' => 'seo'],
            ['key' => 'seo_meta_description', 'value' => 'Discover amazing travel destinations with BitsTravel. Book tours, hotels, flights, and packages for your dream vacation.', 'group' => 'seo'],
            ['key' => 'seo_meta_keywords', 'value' => 'travel, tours, hotels, flights, booking, vacation, adventure', 'group' => 'seo'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }

    private function seedMenus(): void
    {
        // Main Menu
        $mainMenu = Menu::create(['name' => 'Main Menu', 'slug' => 'main-menu', 'location' => 'main']);
        $menuItems = [
            ['title' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['title' => 'Destinations', 'url' => '/destinations', 'sort_order' => 2],
            ['title' => 'Tours', 'url' => '/tours', 'sort_order' => 3],
            ['title' => 'Packages', 'url' => '/packages', 'sort_order' => 4],
            ['title' => 'Hotels', 'url' => '/hotels', 'sort_order' => 5],
            ['title' => 'Flights', 'url' => '/flights', 'sort_order' => 6],
            ['title' => 'Activities', 'url' => '/activities', 'sort_order' => 7],
            ['title' => 'Blog', 'url' => '/blog', 'sort_order' => 8],
            ['title' => 'Contact', 'url' => '/contact', 'sort_order' => 9],
        ];
        foreach ($menuItems as $item) {
            MenuItem::create([...$item, 'menu_id' => $mainMenu->id]);
        }

        // Footer Menu
        $footerMenu = Menu::create(['name' => 'Footer Menu', 'slug' => 'footer-menu', 'location' => 'footer']);
        $footerItems = [
            ['title' => 'About Us', 'url' => '/about', 'sort_order' => 1],
            ['title' => 'FAQ', 'url' => '/faq', 'sort_order' => 2],
            ['title' => 'Privacy Policy', 'url' => '/privacy', 'sort_order' => 3],
            ['title' => 'Terms & Conditions', 'url' => '/terms', 'sort_order' => 4],
        ];
        foreach ($footerItems as $item) {
            MenuItem::create([...$item, 'menu_id' => $footerMenu->id]);
        }
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            ['title' => 'Discover Your Next Adventure', 'subtitle' => 'Explore amazing destinations with BitsTravel', 'button_text' => 'Explore Tours', 'button_url' => '/tours', 'sort_order' => 1],
            ['title' => 'Trek to Everest Base Camp', 'subtitle' => 'Experience the ultimate Himalayan adventure', 'button_text' => 'View Trek', 'button_url' => '/tours', 'sort_order' => 2],
            ['title' => 'Luxury Maldives Getaway', 'subtitle' => 'Paradise awaits in overwater villas', 'button_text' => 'Book Now', 'button_url' => '/packages', 'sort_order' => 3],
        ];

        foreach ($slides as $slide) {
            HeroSlide::create([...$slide, 'status' => true]);
        }
    }

    private function seedHomepageSections(): void
    {
        $sections = [
            ['key' => 'hero_title', 'value' => 'Discover Your Next Adventure'],
            ['key' => 'hero_subtitle', 'value' => 'Explore amazing destinations with BitsTravel'],
            ['key' => 'hero_button_text', 'value' => 'Explore Tours'],
            ['key' => 'hero_button_url', 'value' => '/tours'],
            ['key' => 'statistics_title', 'value' => 'Our Achievements'],
            ['key' => 'features_title', 'value' => 'Why Choose BitsTravel'],
            ['key' => 'why_choose_title', 'value' => 'Why Choose Us'],
            ['key' => 'why_choose_content', 'value' => 'We are committed to providing exceptional travel experiences.'],
            ['key' => 'cta_title', 'value' => 'Ready for Your Next Adventure?'],
            ['key' => 'cta_content', 'value' => 'Let us help you plan the perfect trip.'],
            ['key' => 'cta_button_text', 'value' => 'Contact Us'],
            ['key' => 'cta_button_url', 'value' => '/contact'],
            ['key' => 'newsletter_title', 'value' => 'Subscribe to Our Newsletter'],
            ['key' => 'newsletter_content', 'value' => 'Get travel tips and exclusive offers delivered to your inbox.'],
        ];

        foreach ($sections as $section) {
            HomepageSection::create($section);
        }
    }

    private function seedCustomers(): void
    {
        $customers = [
            ['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com', 'phone' => '+1 234 567 890'],
            ['first_name' => 'Jane', 'last_name' => 'Smith', 'email' => 'jane@example.com', 'phone' => '+1 234 567 891'],
            ['first_name' => 'Mike', 'last_name' => 'Johnson', 'email' => 'mike@example.com', 'phone' => '+1 234 567 892'],
            ['first_name' => 'Sarah', 'last_name' => 'Wilson', 'email' => 'sarah@example.com', 'phone' => '+1 234 567 893'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }

    private function seedBookings(): void
    {
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        $paymentStatuses = ['unpaid', 'partial', 'paid'];
        $types = [
            'tour' => \App\Models\Tour::class,
            'package' => \App\Models\Package::class,
            'hotel' => \App\Models\Hotel::class,
            'flight' => \App\Models\Flight::class,
        ];

        for ($i = 1; $i <= 10; $i++) {
            $typeKey = ['tour', 'package', 'hotel', 'flight'][rand(0, 3)];
            Booking::create([
                'booking_number' => 'BT-' . strtoupper(Str::random(8)),
                'customer_id' => rand(1, 4),
                'bookable_type' => $types[$typeKey],
                'bookable_id' => rand(1, 5),
                'booking_type' => $typeKey,
                'travel_date' => now()->addDays(rand(7, 60)),
                'guests' => rand(1, 4),
                'total_amount' => rand(200, 5000),
                'paid_amount' => rand(0, 2000),
                'status' => $statuses[array_rand($statuses)],
                'payment_status' => $paymentStatuses[array_rand($paymentStatuses)],
                'notes' => $i % 2 == 0 ? 'Special request: Window seat' : null,
            ]);
        }
    }
}
