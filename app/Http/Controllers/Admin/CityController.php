<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('state')->paginate(10);
        $states = State::all();
        return view('admin.city.index', compact('cities', 'states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'state' => 'required',
            'city' => 'required',
        ]);

        City::create([
            'state_id' => $request->state,
            'cityName' => $request->city,
        ]);

        return redirect()->route('admin.city.index')->with('success', 'City Created !!');
    }

    public function edit($id)
    {
        $city = City::findOrFail($id);
        $states = State::all();
        return view('admin.city.edit', compact('city', 'states'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'state' => 'required',
            'city' => 'required',
        ]);

        $city = City::findOrFail($id);
        $city->update([
            'state_id' => $request->state,
            'cityName' => $request->city,
        ]);

        return redirect()->route('admin.city.index')->with('success', 'City Updated !!');
    }

    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->route('admin.city.index')->with('success', 'City deleted !!');
    }
}
