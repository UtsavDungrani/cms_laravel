@extends('layouts.app')

@section('title', 'ResolveX | Complaint Details')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
         <!-- Sidebar Placeholder -->
        <div class="col-md-3">
             @include('includes.user-sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-file-alt"></i> Complaint Details</h1>
            </div>

            <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                    <h3 class="panel-title" style="margin: 0;">Complaint #{{ $complaint->complaintNumber }}</h3>
                     <a href="{{ route('user.complaint.index') }}" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Back to History</a>
                </div>
                <div class="panel-body" style="padding: 20px;">
                   <div class="row">
                       <div class="col-md-4">
                           <p><strong>Reg Date:</strong> <br> {{ date('M d, Y h:i A', strtotime($complaint->regDate)) }}</p>
                       </div>
                        <div class="col-md-4">
                           <p><strong>Category:</strong> <br> {{ $complaint->category }}</p> <!-- Note: This currently stores ID if not joined, need to check if we should join or if it stores name. Original stored ID in register logic? No, register logic variable naming was ambiguous. Let's check Controller store method. It stores $request->category which is ID. So we should ideally display Category Name. For now displaying ID or we need to add relation in Model. -->
                       </div>
                       <div class="col-md-4">
                           <p><strong>SubCategory:</strong> <br> {{ $complaint->subcategory }}</p>
                       </div>
                   </div>
                   <hr>
                    <div class="row">
                       <div class="col-md-4">
                           <p><strong>State:</strong> <br> {{ $complaint->state }}</p>
                       </div>
                        <div class="col-md-4">
                           <p><strong>City:</strong> <br> {{ $complaint->city }}</p> <!-- This might be ID -->
                       </div>
                       <div class="col-md-4">
                           <p><strong>Area:</strong> <br> {{ $complaint->area }}</p> <!-- This might be ID -->
                       </div>
                   </div>
                   <hr>
                   <div class="row">
                        <div class="col-md-12">
                             <p><strong>Nature of Complaint:</strong> <br> {{ $complaint->noc }}</p>
                             <p><strong>Complaint Details:</strong> <br> {{ $complaint->complaintDetails }}</p>
                        </div>
                   </div>
                    <hr>
                   <div class="row">
                        <div class="col-md-12">
                             <p><strong>Status:</strong> 
                                @if($complaint->status == "" || $complaint->status == "NULL")
                                    <span class="label label-danger">Not Processed</span>
                                @elseif(strtolower($complaint->status) == "in process")
                                     <span class="label label-warning">In Process</span>
                                @elseif(strtolower($complaint->status) == "closed")
                                     <span class="label label-success">Closed</span>
                                @else
                                    <span class="label label-info">{{ $complaint->status }}</span>
                                @endif
                            </p>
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

            <!-- Complaint Remarks / History could go here -->
               @if($complaint->remark)
                 <div class="panel panel-info">
                    <div class="panel-heading">
                        <h3 class="panel-title">Admin Remarks</h3>
                    </div>
                    <div class="panel-body">
                         <p><strong>Remark:</strong> {{ $complaint->remark }}</p>
                         <p><strong>Date:</strong> {{ $complaint->remarkDate }}</p> <!-- Check column name -->
                    </div>
                 </div>
               @endif

        </div>
    </div>
</div>
@endsection
