<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        private BookingService $bookingService
    ) {}

    public function index(Request $request)
    {
        $query = Booking::with('customer');

        if ($request->search) {
            $query->where('booking_number', 'LIKE', "%{$request->search}%")
                  ->orWhereHas('customer', function ($q) use ($request) {
                      $q->where('first_name', 'LIKE', "%{$request->search}%")
                        ->orWhere('last_name', 'LIKE', "%{$request->search}%")
                        ->orWhere('email', 'LIKE', "%{$request->search}%");
                  });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->booking_type) {
            $query->where('booking_type', $request->booking_type);
        }

        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('customer', 'bookable');
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed,refunded',
        ]);

        $this->bookingService->updateBookingStatus($booking, $request->status);

        return redirect()->back()
            ->with('success', 'Booking status updated successfully.');
    }

    public function updatePayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,partial,paid,refunded',
            'amount' => 'required|numeric|min:0',
        ]);

        $this->bookingService->updatePaymentStatus($booking, $request->payment_status, $request->amount);

        return redirect()->back()
            ->with('success', 'Payment status updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }
}
