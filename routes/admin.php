<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\TourCategoryController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\FlightController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\HeroSlideController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {

    // Admin Auth
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Admin Panel (Protected)
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['auth', 'admin'])
        ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile', [AdminAuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminAuthController::class, 'updateProfile'])->name('profile.update');
        Route::get('/change-password', [AdminAuthController::class, 'changePassword'])->name('password.change');
        Route::put('/change-password', [AdminAuthController::class, 'updatePassword'])->name('password.update');

        // Countries
        Route::resource('countries', CountryController::class);

        // Cities
        Route::resource('cities', CityController::class)->except(['show']);

        // Destinations
        Route::resource('destinations', DestinationController::class);

        // Tour Categories
        Route::resource('categories', TourCategoryController::class)->except(['show']);

        // Tours
        Route::resource('tours', TourController::class);
        Route::patch('tours/{tour}/toggle-featured', [TourController::class, 'toggleFeatured'])->name('tours.toggle-featured');

        // Packages
        Route::resource('packages', PackageController::class);
        Route::patch('packages/{package}/toggle-featured', [PackageController::class, 'toggleFeatured'])->name('packages.toggle-featured');

        // Hotels
        Route::resource('hotels', HotelController::class);

        // Flights
        Route::resource('flights', FlightController::class);

        // Activities
        Route::resource('activities', ActivityController::class);

        // Bookings
        Route::resource('bookings', BookingController::class)->except(['create', 'store']);
        Route::put('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
        Route::put('bookings/{booking}/payment', [BookingController::class, 'updatePayment'])->name('bookings.update-payment');

        // Testimonials
        Route::resource('testimonials', TestimonialController::class);

        // Blog
        Route::resource('blogs', BlogController::class);
        Route::resource('blog-categories', BlogCategoryController::class)->except(['show']);

        // FAQ
        Route::resource('faq', FaqController::class);

        // Gallery
        Route::resource('gallery', GalleryController::class);
        Route::delete('gallery/items/{item}', [GalleryController::class, 'destroyItem'])->name('gallery.items.destroy');

        // Newsletter
        Route::get('newsletter', [SubscriberController::class, 'index'])->name('newsletter.index');
        Route::delete('newsletter/{subscriber}', [SubscriberController::class, 'destroy'])->name('newsletter.destroy');
        Route::get('newsletter/export', [SubscriberController::class, 'export'])->name('newsletter.export');

        // Contact Messages
        Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
        Route::post('messages/{message}/reply', [ContactMessageController::class, 'reply'])->name('messages.reply');

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'general'])->name('general');
            Route::put('/general', [SettingController::class, 'updateGeneral'])->name('general.update');
            Route::get('/company', [SettingController::class, 'company'])->name('company');
            Route::put('/company', [SettingController::class, 'updateCompany'])->name('company.update');
            Route::get('/email', [SettingController::class, 'email'])->name('email');
            Route::put('/email', [SettingController::class, 'updateEmail'])->name('email.update');
            Route::get('/social', [SettingController::class, 'social'])->name('social');
            Route::put('/social', [SettingController::class, 'updateSocial'])->name('social.update');
            Route::get('/seo', [SettingController::class, 'seo'])->name('seo');
            Route::put('/seo', [SettingController::class, 'updateSeo'])->name('seo.update');
            Route::get('/analytics', [SettingController::class, 'analytics'])->name('analytics');
            Route::put('/analytics', [SettingController::class, 'updateAnalytics'])->name('analytics.update');
        });

        // Menus
        Route::resource('menus', MenuController::class)->except(['edit']);
        Route::post('menus/{menu}/items', [MenuController::class, 'addItem'])->name('menus.items.store');
        Route::put('menus/items/{item}', [MenuController::class, 'updateItem'])->name('menus.items.update');
        Route::delete('menus/items/{item}', [MenuController::class, 'destroyItem'])->name('menus.items.destroy');

        // Homepage CMS
        Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage.index');
        Route::put('/homepage', [HomepageController::class, 'update'])->name('homepage.update');

        // Hero Slides
        Route::resource('hero-slides', HeroSlideController::class);

        // Users
        Route::resource('users', UserController::class)->except(['edit']);

        // Roles
        Route::resource('roles', RoleController::class)->except(['show']);
    });

});
