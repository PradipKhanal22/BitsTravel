<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Public Pages
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/faq', 'faq')->name('faq');
Route::view('/search', 'search')->name('search');
Route::view('/privacy', 'public/privacy')->name('privacy');
Route::view('/terms', 'public/terms')->name('terms');

// Tours
Route::get('/tours', function () {
    return view('public.tours.index');
})->name('tours.index');

Route::get('/tours/{slug}', function () {
    return view('public.tours.show');
})->name('tours.show');

// Destinations
Route::get('/destinations', function () {
    return view('public.destinations.index');
})->name('destinations.index');

Route::get('/destinations/{slug}', function () {
    return view('public.destinations.show');
})->name('destinations.show');

// Packages
Route::get('/packages', function () {
    return view('public.packages.index');
})->name('packages.index');

Route::get('/packages/{slug}', function () {
    return view('public.packages.show');
})->name('packages.show');

// Hotels
Route::view('/hotels', 'public/hotels')->name('hotels');

Route::get('/hotels/{slug}', function () {
    return view('public.hotels.show');
})->name('hotels.show');

// Flights
Route::view('/flights', 'public/flights')->name('flights');

Route::get('/flights/results', function () {
    return view('public.flights.results');
})->name('flights.results');

// Activities
Route::view('/activities', 'public/activities')->name('activities');

// Visa
Route::view('/visa', 'public/visa')->name('visa');

// Gallery
Route::get('/gallery', function () {
    return view('public.gallery.index');
})->name('gallery');

// Testimonials
Route::view('/testimonials', 'public/testimonials')->name('testimonials');

// Blog
Route::get('/blog', function () {
    return view('public.blog.index');
})->name('blog.index');

Route::get('/blog/{slug}', function () {
    return view('public.blog.show');
})->name('blog.show');

// Booking
Route::get('/booking', function () {
    return view('public.booking.index');
})->name('booking.index');

Route::get('/booking/checkout', function () {
    return view('public.booking.checkout');
})->name('booking.checkout');

// Auth Pages (Public)
Route::get('/login', function () {
    return view('public.auth.login');
})->name('login');

Route::get('/register', function () {
    return view('public.auth.register');
})->name('register');

Route::get('/forgot-password', function () {
    return view('public.auth.forgot-password');
})->name('password.request');

// Dashboard (Protected)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
