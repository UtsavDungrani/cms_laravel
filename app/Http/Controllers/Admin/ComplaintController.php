<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use App\Models\ComplaintRemark;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    // Generic index for status filtering
    public function index(Request $request, $status = null)
    {
        $query = Complaint::query();

        $title = 'All Complaints';
        
        // Handle Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('complaintNumber', 'like', "%$search%")
                  ->orWhere('noc', 'like', "%$search%")
                  ->orWhere('complaintDetails', 'like', "%$search%")
                  ->orWhereHas('user', function($uq) use ($search) {
                        $uq->where('fullName', 'like', "%$search%");
                  });
            });
            $title = "Search Results for '$search'";
        }

        switch($status) {
            case 'not-processed':
                $query->whereNull('status'); // Matches generic behavior of NULL or empty usually
                $title = 'Not Processed Complaints';
                break;
            case 'in-process':
                $query->where('status', 'in process');
                $title = 'In Process Complaints';
                break;
            case 'closed':
                 $query->where('status', 'closed');
                 $title = 'Closed Complaints';
                 break;
            default:
                // All or generic
                break;
        }

        $complaints = $query->with('user')->orderBy('regDate', 'desc')->get(); // Assuming 'user' relation exists in Complaint model, need to add it if not.

        return view('admin.complaint.index', compact('complaints', 'title', 'status'));
    }

    public function show($id)
    {
        $complaint = Complaint::with('user')->where('complaintNumber', $id)->firstOrFail();
        $remarks = ComplaintRemark::where('complaintNumber', $id)->get();
        return view('admin.complaint.show', compact('complaint', 'remarks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'remark' => 'required'
        ]);

        $complaint = Complaint::where('complaintNumber', $id)->firstOrFail();
        
        // Update Complaint Status
        $complaint->status = $request->status;
        $complaint->save(); // Timestamp auto-handled by model config

        // Add Remark
        ComplaintRemark::create([
            'complaintNumber' => $id,
            'status' => $request->status,
            'remark' => $request->remark,
            // 'remarkDate' handled by CreateAt in model
        ]);

        return redirect()->back()->with('success', 'Complaint Updated Successfully !!');
    }

    public function userProfile($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.show', compact('user'));
    }
}
