@extends('layouts.app')

@section('title', 'ResolveX | Complaint History')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
         <!-- Sidebar Placeholder -->
        <div class="col-md-3">
             @include('includes.user-sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-history"></i> Your Complaint History</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success" style="border-left: 5px solid green;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-body" style="padding: 20px;">
                    <table class="table table-bordered table-striped" style="margin: 0;">
                        <thead>
                            <tr>
                                <th>Complaint No</th>
                                <th>Reg Date</th>
                                <th>Last Update</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($complaints as $complaint)
                            <tr>
                                <td>{{ $complaint->complaintNumber }}</td>
                                <td>{{ date('M d, Y', strtotime($complaint->regDate)) }}</td>
                                <td>{{ $complaint->lastUpdationDate ? date('M d, Y', strtotime($complaint->lastUpdationDate)) : 'N/A' }}</td>
                                <td>
                                    @if($complaint->status == "" || $complaint->status == "NULL")
                                        <span class="label label-danger">Not Processed</span>
                                    @elseif(strtolower($complaint->status) == "in process")
                                         <span class="label label-warning">In Process</span>
                                    @elseif(strtolower($complaint->status) == "closed")
                                         <span class="label label-success">Closed</span>
                                    @else
                                        <span class="label label-info">{{ $complaint->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('user.complaint.show', $complaint->complaintNumber) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No complaints found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
