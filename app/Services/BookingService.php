<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'phone' => $data['phone'] ?? null,
                    'user_id' => auth()->id(),
                ]
            );

            $bookableClass = match ($data['booking_type']) {
                'tour' => \App\Models\Tour::class,
                'package' => \App\Models\Package::class,
                'hotel' => \App\Models\Hotel::class,
                'flight' => \App\Models\Flight::class,
                'activity' => \App\Models\Activity::class,
                'visa' => \App\Models\VisaService::class,
            };

            $bookable = $bookableClass::findOrFail($data['bookable_id']);
            $totalAmount = $bookable->sale_price ?? $bookable->price;

            $booking = Booking::create([
                'booking_number' => 'BT-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'bookable_type' => $bookableClass,
                'bookable_id' => $data['bookable_id'],
                'booking_type' => $data['booking_type'],
                'travel_date' => $data['travel_date'],
                'guests' => $data['guests'],
                'total_amount' => $totalAmount * $data['guests'],
                'notes' => $data['notes'] ?? null,
                'special_requests' => $data['special_requests'] ?? null,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            return $booking;
        });
    }

    public function updateBookingStatus(Booking $booking, string $status): Booking
    {
        $booking->update(['status' => $status]);
        return $booking;
    }

    public function updatePaymentStatus(Booking $booking, string $paymentStatus, float $amount = 0): Booking
    {
        $booking->update([
            'payment_status' => $paymentStatus,
            'paid_amount' => $booking->paid_amount + $amount,
        ]);
        return $booking;
    }

    public function getBookingStats(): array
    {
        return [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'revenue' => Booking::where('payment_status', 'paid')->sum('total_amount'),
            'monthly_revenue' => Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount'),
        ];
    }
}
