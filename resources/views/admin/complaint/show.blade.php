@extends('layouts.app')

@section('title', 'ResolveX | Complaint Details')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
        <div class="col-md-3">
             @include('includes.sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-file-text"></i> Complaint Details</h1>
            </div>

             @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px;">
                <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                    <h3 class="panel-title">Complaint #{{ $complaint->complaintNumber }} - {{ $complaint->user->fullName ?? 'Unknown User' }}</h3>
                </div>
                <div class="panel-body" style="padding: 20px;">
                     <div class="row">
                        <div class="col-md-6">
                            <p><strong>Category:</strong> {{ $complaint->category }}</p>
                            <p><strong>SubCategory:</strong> {{ $complaint->subcategory }}</p>
                            <p><strong>Complaint Type:</strong> {{ $complaint->complaintType }}</p>
                             <p><strong>Status:</strong> 
                                @if($complaint->status == "" || $complaint->status == "NULL")
                                    <span class="label label-danger">Not Processed</span>
                                @elseif(strtolower($complaint->status) == "in process")
                                     <span class="label label-warning">In Process</span>
                                @elseif(strtolower($complaint->status) == "closed")
                                     <span class="label label-success">Closed</span>
                                @endif
                             </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>State:</strong> {{ $complaint->state }}</p>
                            <p><strong>City:</strong> {{ $complaint->city }}</p>
                            <p><strong>Area:</strong> {{ $complaint->area }}</p>
                            <p><strong>Date:</strong> {{ date('d-m-Y h:i A', strtotime($complaint->regDate)) }}</p>
                            <p><strong>User Profile:</strong> <a href="{{ route('admin.user.show', $complaint->userId) }}" target="_blank" class="btn btn-info btn-xs">View User</a></p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                         <div class="col-md-12">
                             <p><strong>Nature of Complaint:</strong> {{ $complaint->noc }}</p>
                             <p><strong>Complaint Details:</strong><br> {{ $complaint->complaintDetails }}</p>
                         </div>
                    </div>
                     @if($complaint->complaintFile)
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <strong>Attached Document:</strong>
                            <a href="{{ asset('complaintdocs/' . $complaint->complaintFile) }}" target="_blank" class="btn btn-xs btn-primary">View Document</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Remarks History -->
            @foreach($remarks as $remark)
            <div class="panel panel-info" style="margin-bottom: 20px;">
                <div class="panel-heading">
                    <h3 class="panel-title">Remark ({{ $remark->status }}) - {{ date('d-m-Y h:i A', strtotime($remark->remarkDate)) }}</h3>
                </div>
                <div class="panel-body">
                    {{ $remark->remark }}
                </div>
            </div>
            @endforeach

            <!-- Take Action -->
             @if(strtolower($complaint->status) != "closed")
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-pencil"></i> Take Action</h3>
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('admin.complaint.update', $complaint->complaintNumber) }}">
                        @csrf
                        <div class="form-group">
                            <label>Complaint Status</label>
                            <select name="status" class="form-control" required>
                                <option value="">Select Status</option>
                                <option value="in process">In Process</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Remark</label>
                            <textarea name="remark" rows="5" class="form-control" required placeholder="Enter remark here..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="background: var(--primary-color);">Update</button>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-info">
                This complaint has been closed.
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
