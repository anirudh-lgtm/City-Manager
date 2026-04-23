<?php

namespace App\Http\Controllers;

use App\Models\City;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index()
    {
        $totalCities  = City::count();
        $activeCities = City::where('is_active', true)->count();
        $recentCities = City::latest()->take(5)->get();

        return view('dashboard.index', compact('totalCities', 'activeCities', 'recentCities'));
    }
}
