<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Display a listing of cities.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $cities = City::when($search, function ($query, $search) {
                $query->where('city_name', 'like', "%{$search}%")
                      ->orWhere('state', 'like', "%{$search}%");
            })
            ->orderBy('city_name')
            ->paginate(10)
            ->withQueryString();

        return view('cities.index', compact('cities', 'search'));
    }

    /**
     * Show the form for creating a new city.
     */
    public function create()
    {
        return view('cities.create');
    }

    /**
     * Store a newly created city in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_name'  => 'required|string|max:100|unique:tbl_cities,city_name',
            'state'      => 'required|string|max:100',
            'population' => 'nullable|string|max:50',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        City::create($validated);

        return redirect()->route('cities.index')
            ->with('success', "City '{$validated['city_name']}' has been added successfully.");
    }

    /**
     * Show the form for editing the specified city.
     */
    public function edit(City $city)
    {
        return view('cities.edit', compact('city'));
    }

    /**
     * Update the specified city in storage.
     */
    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'city_name'  => 'required|string|max:100|unique:tbl_cities,city_name,' . $city->id,
            'state'      => 'required|string|max:100',
            'population' => 'nullable|string|max:50',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $city->update($validated);

        return redirect()->route('cities.index')
            ->with('success', "City '{$city->city_name}' has been updated successfully.");
    }

    /**
     * Remove the specified city from storage.
     */
    public function destroy(City $city)
    {
        $cityName = $city->city_name;
        $city->delete();

        return redirect()->route('cities.index')
            ->with('success', "City '{$cityName}' has been deleted successfully.");
    }
}
