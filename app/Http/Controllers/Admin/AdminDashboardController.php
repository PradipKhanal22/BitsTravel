<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Tour;
use App\Models\Package;
use App\Models\Blog;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('total_amount'),
            'total_tours' => Tour::count(),
            'total_packages' => Package::count(),
            'total_blogs' => Blog::count(),
            'total_messages' => ContactMessage::count(),
            'total_subscribers' => Subscriber::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        ];

        $monthlyBookings = Booking::selectRaw("MONTH(created_at) as month, COUNT(*) as count")
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $monthlyRevenue = Booking::selectRaw("MONTH(created_at) as month, SUM(total_amount) as revenue")
            ->where('payment_status', 'paid')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('revenue', 'month')
            ->toArray();

        $recentBookings = Booking::with('customer')
            ->latest()
            ->limit(10)
            ->get();

        $latestUsers = User::latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats', 'monthlyBookings', 'monthlyRevenue',
            'recentBookings', 'latestUsers'
        ));
    }
}
