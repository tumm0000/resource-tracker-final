<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Toon een lijst van alle resources.
     */
    public function index()
    {
        $resources = Resource::all();
        
        return view('resources', compact('resources'));
    }

    /**
     * Toon één specifieke resource.
     */
    public function show($id)
    {
        // Zoek de resource of geef een 404 als hij niet bestaat
        $resource = Resource::findOrFail($id);

        return view('resource-show', compact('resource'));
    }

    public function dashboard()
{
    $bookings = \App\Models\Booking::with(['resource'])
    ->where('user_id', auth()->id()) //ingelogd persoon
    ->orderBy('start_date', 'desc')
    ->get();
    
    return view('dashboard', compact('bookings'));
}
}