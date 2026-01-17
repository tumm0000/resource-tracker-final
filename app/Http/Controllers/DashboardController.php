<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function dashboard()
{
    $bookings = \App\Models\Booking::with(['resource', 'user'])->get();
    
    foreach($bookings as $booking) {
        // Logica: Mag alleen gecanceld worden als het status 'active' is 
        // EN de datum is nog niet verstreken (bijvoorbeeld)
        $booking->can_cancel = $booking->status === 'active'; 
    }

    return view('dashboard', compact('bookings'));
}
}
