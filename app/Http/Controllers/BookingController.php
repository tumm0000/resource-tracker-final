<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Sla een nieuwe boeking op.
     */
    public function store(Request $request)
    {
        $request->validate([
            'resource_id' => 'required|exists:resources,id',
        ]);

        $resource = Resource::findOrFail($request->resource_id);

        // Check of het item al bezet is
        if (!$resource->is_available) {
            return back()->with('error', 'This item is already reserved.');
        }

        // Bereken data (maximaal 1 maand)
        $startDate = now();
        $endDate = now()->addMonth();

        // Boeking aanmaken
        Booking::create([
            'user_id' => Auth::id(),
            'resource_id' => $resource->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
        ]);

        // Product op onbeschikbaar zetten
        $resource->update(['is_available' => false]);

        return redirect()->route('bookings.dashboard')
            ->with('success', 'Reservation confirmed until ' . $endDate->format('d-m-Y'));
    }

    /**
     * Annuleer een boeking.
     */
   public function cancel($id)
{
    $booking = \App\Models\Booking::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail(); // Geeft een 404 als de boeking niet van jou is

    $booking->update(['status' => 'cancelled']);
    $booking->resource->update(['is_available' => true]);

    return back()->with('success', 'Your reservation has been cancelled.');
}

}