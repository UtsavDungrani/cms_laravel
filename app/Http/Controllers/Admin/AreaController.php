<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State; // For filtering cities potentially, though area usually linked to city directly.
use App\Models\Area;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::with('city')->paginate(10);
        $cities = City::all();
        return view('admin.area.index', compact('areas', 'cities'));
    }

    public function create()
    {
        // We might want to select state first then city via AJAX, but for simple admin management linked to existing logic
        // often just showing all cities or grouped is fine. For now, let's just show all cities.
        // Or better, let's pass all cities like before.
        $cities = City::all();
        return view('admin.area.create', compact('cities'));
        // Note: The original PHP code might have used dynamic loading or just a big list.
        // Let's stick to index/store pattern in same view if simple, or separate if complex.
        // The previous index views had the create form embedded. I'll stick to that.
    }

    public function store(Request $request)
    {
        $request->validate([
            'city' => 'required',
            'area' => 'required',
        ]);

        Area::create([
            'city_id' => $request->city,
            'areaName' => $request->area,
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area Created !!');
    }

    public function edit($id)
    {
        $area = Area::findOrFail($id);
        $cities = City::all();
        return view('admin.area.edit', compact('area', 'cities'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'city' => 'required',
            'area' => 'required',
        ]);

        $area = Area::findOrFail($id);
        $area->update([
            'city_id' => $request->city,
            'areaName' => $request->area,
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area Updated !!');
    }

    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        $area->delete();

        return redirect()->route('admin.area.index')->with('success', 'Area deleted !!');
    }
}
