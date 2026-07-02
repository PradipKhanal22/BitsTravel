<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourPublicController;
use App\Http\Controllers\DestinationPublicController;
use App\Http\Controllers\PackagePublicController;
use App\Http\Controllers\HotelPublicController;
use App\Http\Controllers\FlightPublicController;
use App\Http\Controllers\ActivityPublicController;
use App\Http\Controllers\BlogPublicController;
use App\Http\Controllers\GalleryPublicController;
use App\Http\Controllers\TestimonialPublicController;
use App\Http\Controllers\BookingPublicController;
use App\Http\Controllers\ContactPublicController;
use App\Http\Controllers\SearchPublicController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Public Pages
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');

// Search
Route::get('/search', [SearchPublicController::class, 'index'])->name('search');

// Tours
Route::get('/tours', [TourPublicController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourPublicController::class, 'show'])->name('tours.show');

// Destinations
Route::get('/destinations', [DestinationPublicController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationPublicController::class, 'show'])->name('destinations.show');

// Packages
Route::get('/packages', [PackagePublicController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackagePublicController::class, 'show'])->name('packages.show');

// Hotels
Route::get('/hotels', [HotelPublicController::class, 'index'])->name('hotels');
Route::get('/hotels/{slug}', [HotelPublicController::class, 'show'])->name('hotels.show');

// Flights
Route::get('/flights', [FlightPublicController::class, 'index'])->name('flights');
Route::get('/flights/results', [FlightPublicController::class, 'results'])->name('flights.results');

// Activities
Route::get('/activities', [ActivityPublicController::class, 'index'])->name('activities');

// Visa
Route::view('/visa', 'public.visa')->name('visa');

// Gallery
Route::get('/gallery', [GalleryPublicController::class, 'index'])->name('gallery');

// Testimonials
Route::get('/testimonials', [TestimonialPublicController::class, 'index'])->name('testimonials');

// Blog
Route::get('/blog', [BlogPublicController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogPublicController::class, 'show'])->name('blog.show');

// Booking
Route::get('/booking', [BookingPublicController::class, 'index'])->name('booking.index');
Route::get('/booking/checkout', [BookingPublicController::class, 'checkout'])->name('booking.checkout');
Route::post('/booking', [BookingPublicController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{bookingNumber}', [BookingPublicController::class, 'confirmation'])->name('booking.confirmation');

// Contact & Newsletter
Route::post('/contact', [ContactPublicController::class, 'store'])->name('contact.store');
Route::post('/subscribe', [ContactPublicController::class, 'subscribe'])->name('subscribe');
Route::post('/visa-inquiry', [ContactPublicController::class, 'visaInquiry'])->name('visa.inquiry');

// Dashboard (Protected)
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
