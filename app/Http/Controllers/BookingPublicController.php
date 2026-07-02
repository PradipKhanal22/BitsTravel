<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\Package;
use App\Models\Hotel;
use App\Models\Activity;
use App\Models\Flight;
use App\Models\VisaService;
use App\Services\BookingService;
use App\Http\Requests\StoreBookingRequest;
use Illuminate\Http\Request;

class BookingPublicController extends Controller
{
    public function __construct(
        private BookingService $bookingService
    ) {}

    public function index()
    {
        return view('public.booking.index');
    }

    public function checkout(Request $request)
    {
        $type = $request->type ?? 'tour';
        $id = $request->id;

        $bookable = match ($type) {
            'tour' => Tour::active()->findOrFail($id),
            'package' => Package::active()->findOrFail($id),
            'hotel' => Hotel::active()->findOrFail($id),
            'flight' => Flight::active()->findOrFail($id),
            'activity' => Activity::active()->findOrFail($id),
            'visa' => VisaService::active()->findOrFail($id),
            default => abort(404),
        };

        return view('public.booking.checkout', compact('type', 'bookable'));
    }

    public function store(StoreBookingRequest $request)
    {
        $booking = $this->bookingService->createBooking($request->validated());

        return redirect()->route('booking.confirmation', $booking->booking_number)
            ->with('success', 'Booking created successfully! Your booking number is: ' . $booking->booking_number);
    }

    public function confirmation(string $bookingNumber)
    {
        $booking = Booking::where('booking_number', $bookingNumber)
            ->with('customer', 'bookable')
            ->firstOrFail();

        return view('public.booking.confirmation', compact('booking'));
    }
}
