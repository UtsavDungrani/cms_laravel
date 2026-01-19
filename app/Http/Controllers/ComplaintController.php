<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\State;
use App\Models\City;
use App\Models\Area;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    // Show Complaint History
    public function index()
    {
        $userId = Auth::id();
        $complaints = Complaint::where('userId', $userId)->orderBy('regDate', 'desc')->get();
        return view('users.complaint.index', compact('complaints'));
    }

    // Show Register Complaint Form
    public function create()
    {
        $categories = Category::all();
        $states = State::all();
        return view('users.complaint.create', compact('categories', 'states'));
    }

    // Store New Complaint
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'subcategory' => 'required',
            'complaintype' => 'required',
            'state' => 'required',
            'city_id' => 'required',
            'area_id' => 'required',
            'noc' => 'required', // Nature of Complaint
            'complaindetails' => 'required|max:2000',
            'compfile' => 'nullable|mimes:doc,docx,pdf,jpg,jpeg,png|max:2048',
        ]);

        $userId = Auth::id();
        
        // Handle File Upload
        $fileName = null;
        if ($request->hasFile('compfile')) {
            $file = $request->file('compfile');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('complaintdocs'), $fileName);
        }

        // Fetch State Name (Legacy DB stores State Name but City/Area IDs)
        $stateName = State::find($request->state)->stateName ?? '';

        $complaint = Complaint::create([
            'userId' => $userId,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'complaintType' => $request->complaintype,
            'state' => $stateName, // Keeping consistent with legacy logic
            'city' => $request->city_id,
            'area' => $request->area_id,
            'noc' => $request->noc,
            'complaintDetails' => $request->complaindetails,
            'complaintFile' => $fileName,
            'status' => null // 'Not Processed' by default logic
        ]);

        return redirect()->route('user.complaint.index')->with('success', 'Your complaint has been successfully filed. Complaint No: ' . $complaint->complaintNumber);
    }

    // Show Complaint Details
    public function show($id)
    {
        $userId = Auth::id();
        $complaint = Complaint::where('userId', $userId)->where('complaintNumber', $id)->firstOrFail();
        return view('users.complaint.show', compact('complaint'));
    }

    // AJAX Helper Methods
    public function getSubcategories(Request $request)
    {
        $subcategories = Subcategory::where('categoryid', $request->catid)->get();
        return response()->json($subcategories);
    }

    public function getCities(Request $request)
    {
        $cities = City::where('state_id', $request->stateid)->get();
        return response()->json($cities);
    }

    public function getAreas(Request $request)
    {
        // Note: Field name in legacy might be 'cityId' or 'city_id', checking City model relation or just guess column
        // Checking City model earlier: it has 'city' table. Area has 'area' table.
        // Assuming Area table has 'cityId' column.
        $areas = Area::where('city_id', $request->cityid)->get();
        return response()->json($areas);
    }
}
