<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;

class StateController extends Controller
{
    public function index()
    {
        $states = State::paginate(10);
        return view('admin.state.index', compact('states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'state' => 'required|unique:state,stateName',
            'description' => 'required',
        ]);

        State::create([
            'stateName' => $request->state,
            'stateDescription' => $request->description,
        ]);

        return redirect()->route('admin.state.index')->with('success', 'State added Successfully !!');
    }

    public function edit($id)
    {
        $state = State::findOrFail($id);
        return view('admin.state.edit', compact('state'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'state' => 'required', // Should be unique but ignore current id ideally
            'description' => 'required',
        ]);

        $state = State::findOrFail($id);
        $state->update([
            'stateName' => $request->state,
            'stateDescription' => $request->description,
        ]);

        return redirect()->route('admin.state.index')->with('success', 'State Updated !!');
    }

    public function destroy($id)
    {
        $state = State::findOrFail($id);
        $state->delete();

        return redirect()->route('admin.state.index')->with('success', 'State deleted !!');
    }
}
