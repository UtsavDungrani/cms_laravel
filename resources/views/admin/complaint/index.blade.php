@extends('layouts.app')

@section('title', 'ResolveX | Manage Complaints')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
        <div class="col-md-3">
             @include('includes.sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-tasks"></i> {{ $title }}</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

             <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-body" style="padding: 20px;">
                    <table class="table table-bordered table-striped datatable" style="width:100%">
                        <thead>
                            <tr>
                                <th>Complaint No</th>
                                <th>Complainant Name</th>
                                <th>Reg Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($complaints as $complaint)
                            <tr>
                                <td>{{ $complaint->complaintNumber }}</td>
                                <td>{{ $complaint->user->fullName ?? 'Unknown' }}</td>
                                <td>{{ date('d-m-Y', strtotime($complaint->regDate)) }}</td>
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
                                    <a href="{{ route('admin.complaint.show', $complaint->complaintNumber) }}" class="btn btn-primary btn-xs">
                                        <i class="fa fa-edit"></i> View Details
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
             </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable();
    });
</script>
@endsection
